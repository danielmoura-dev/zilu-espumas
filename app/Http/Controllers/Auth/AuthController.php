<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use Resend\Laravel\Facades\Resend;

class AuthController extends Controller
{
    // ─── Exibir formulário de login ───────────────────────────────────────────
    public function showLogin()
    {
        return view('auth.login');
    }

    // ─── Processar login ──────────────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'O e-mail é obrigatório.',
            'email.email'       => 'Informe um e-mail válido.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (is_null($user->email_verified_at)) {
                Auth::logout();
                $this->sendOtp($user);
                return redirect()->route('auth.otp.form', ['email' => $user->email])
                    ->with('info', 'Confirme seu e-mail antes de continuar.');
            }

            return redirect()->intended(
                $user->isAdmin() ? route('admin.dashboard') : route('home')
            );
        }

        return back()->withErrors(['email' => 'E-mail ou senha incorretos.'])->withInput();
    }

    // ─── Exibir formulário de registro ───────────────────────────────────────
    public function showRegister()
    {
        return view('auth.register');
    }

    // ─── Processar registro ───────────────────────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required'      => 'O nome é obrigatório.',
            'email.required'     => 'O e-mail é obrigatório.',
            'email.unique'       => 'Este e-mail já está cadastrado.',
            'password.required'  => 'A senha é obrigatória.',
            'password.min'       => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'As senhas não coincidem.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'customer',
        ]);

        $this->sendOtp($user);

        return redirect()->route('auth.otp.form', ['email' => $user->email])
            ->with('success', 'Cadastro realizado! Verifique seu e-mail para continuar.');
    }

    // ─── Exibir formulário OTP ────────────────────────────────────────────────
    public function showOtpForm(Request $request)
    {
        return view('auth.otp', ['email' => $request->query('email')]);
    }

    // ─── Verificar OTP ────────────────────────────────────────────────────────
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|string|size:6',
        ], [
            'code.required' => 'Informe o código.',
            'code.size'     => 'O código deve ter 6 dígitos.',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $otp = OtpCode::where('user_id', $user->id)
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'Código inválido ou expirado.']);
        }

        $otp->update(['used' => true]);
        $user->update(['email_verified_at' => now()]);

        Auth::login($user);

        return redirect()->intended(
            $user->isAdmin() ? route('admin.dashboard') : route('home')
        )->with('success', 'E-mail verificado com sucesso!');
    }

    // ─── Reenviar OTP ─────────────────────────────────────────────────────────
    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->firstOrFail();

        $this->sendOtp($user);

        return back()->with('success', 'Novo código enviado para seu e-mail!');
    }

    // ─── Logout ───────────────────────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // ─── Google OAuth: redirecionar ───────────────────────────────────────────
    public function googleRedirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // ─── Google OAuth: callback ───────────────────────────────────────────────
    public function googleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('auth.login')
                ->withErrors(['email' => 'Falha na autenticação com o Google.']);
        }

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name'              => $googleUser->getName(),
                'google_id'         => $googleUser->getId(),
                'email_verified_at' => now(),
                'password'          => null,
            ]
        );

        Auth::login($user, true);

        return redirect()->intended(
            $user->isAdmin() ? route('admin.dashboard') : route('home')
        );
    }

    // ─── Helper: enviar OTP via Resend ────────────────────────────────────────
    private function sendOtp(User $user): void
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(15),
            'used'       => false,
        ]);

        if (empty(config('services.resend.key'))) {
            Log::info("OTP para {$user->email}: {$code}");
            return;
        }

        Resend::emails()->send([
            'from'    => 'Zilu Espumas <noreply@ziluespumas.com.br>',
            'to'      => [$user->email],
            'subject' => 'Seu código de verificação — Zilu Espumas',
            'html'    => "
                <div style='font-family:sans-serif;max-width:480px;margin:auto;padding:32px;'>
                    <h2 style='color:#1e40af;'>Zilu Espumas</h2>
                    <p>Olá, <strong>{$user->name}</strong>!</p>
                    <p>Seu código de verificação é:</p>
                    <div style='font-size:42px;font-weight:bold;letter-spacing:12px;color:#1d4ed8;
                                text-align:center;padding:24px;background:#eff6ff;border-radius:12px;
                                margin:24px 0;'>
                        {$code}
                    </div>
                    <p style='color:#6b7280;font-size:14px;'>
                        Este código expira em <strong>15 minutos</strong>.
                        Se você não solicitou isso, ignore este e-mail.
                    </p>
                </div>
            ",
        ]);
    }
}