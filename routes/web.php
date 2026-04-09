<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// ─── Página inicial (temporária) ──────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Autenticação ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');

    // OTP
    Route::get('/verificar-email', [AuthController::class, 'showOtpForm'])->name('auth.otp.form');
    Route::post('/verificar-email', [AuthController::class, 'verifyOtp'])->name('auth.otp.verify');
    Route::post('/reenviar-codigo', [AuthController::class, 'resendOtp'])->name('auth.otp.resend');

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

// ─── Admin (será expandido nas próximas etapas) ───────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});