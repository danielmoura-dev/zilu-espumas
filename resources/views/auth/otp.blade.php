@extends('layouts.auth')

@section('title', 'Verificar E-mail — Zilu Espumas')

@section('content')
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-100 rounded-full mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Verifique seu e-mail</h2>
        <p class="text-gray-500 text-sm mt-2">
            Enviamos um código de 6 dígitos para<br>
            <strong class="text-gray-700">{{ $email }}</strong>
        </p>
    </div>

    <form method="POST" action="{{ route('auth.otp.verify') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        {{-- Inputs OTP --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3 text-center">Código de verificação</label>
            <div class="flex gap-2 justify-center" id="otp-inputs">
                @for($i = 0; $i < 6; $i++)
                    <input
                        type="text"
                        maxlength="1"
                        inputmode="numeric"
                        pattern="[0-9]"
                        class="otp-digit w-12 h-14 text-center text-xl font-bold border-2 border-gray-200 rounded-xl
                               focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200
                               text-gray-800 transition"
                    >
                @endfor
            </div>
            <input type="hidden" name="code" id="otp-hidden">
            @error('code')
                <p class="mt-2 text-xs text-red-500 text-center">{{ $message }}</p>
            @enderror
        </div>

        {{-- Timer --}}
        <div class="text-center text-sm text-gray-500">
            O código expira em <span id="timer" class="font-semibold text-primary-600">15:00</span>
        </div>

        {{-- Botão verificar --}}
        <button type="submit"
            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4
                   rounded-xl transition duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Verificar código
        </button>
    </form>

    {{-- Reenviar --}}
    <form method="POST" action="{{ route('auth.otp.resend') }}" class="mt-4">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit"
            class="w-full text-sm text-gray-500 hover:text-primary-600 transition py-2">
            Não recebeu o código? <span class="font-semibold text-primary-600">Reenviar</span>
        </button>
    </form>

    <script>
        // ─── OTP Input: navegar entre campos automaticamente ──────────────────
        const inputs = document.querySelectorAll('.otp-digit');
        const hidden = document.getElementById('otp-hidden');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val;

                if (val && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateHidden();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData)
                    .getData('text').replace(/\D/g, '').slice(0, 6);
                paste.split('').forEach((char, i) => {
                    if (inputs[i]) inputs[i].value = char;
                });
                updateHidden();
                if (inputs[paste.length - 1]) inputs[paste.length - 1].focus();
            });
        });

        function updateHidden() {
            hidden.value = Array.from(inputs).map(i => i.value).join('');
        }

        // ─── Timer countdown ──────────────────────────────────────────────────
        let seconds = 15 * 60;
        const timerEl = document.getElementById('timer');

        const interval = setInterval(() => {
            seconds--;
            if (seconds <= 0) {
                clearInterval(interval);
                timerEl.textContent = 'Expirado';
                timerEl.classList.replace('text-primary-600', 'text-red-500');
                return;
            }
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
        }, 1000);
    </script>
@endsection