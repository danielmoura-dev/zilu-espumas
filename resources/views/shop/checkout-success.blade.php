@extends('layouts.app')

@section('title', 'Pedido Realizado — Zilu Espumas')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">

    {{-- Header --}}
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Pedido realizado com sucesso!</h1>
        <p class="text-gray-500 mt-2">Pedido <strong class="text-primary-700">#{{ $order->id }}</strong></p>
    </div>

    {{-- PIX --}}
    @if($order->pix_qr_code)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h2 class="font-bold text-gray-800 text-lg mb-2 text-center">Pague agora via PIX</h2>
            <p class="text-sm text-gray-500 text-center mb-6">
                O pedido será confirmado automaticamente após o pagamento.
                O código expira em <strong>30 minutos</strong>.
            </p>

            {{-- QR Code --}}
            @if($order->pix_qr_code_base64)
                <div class="flex justify-center mb-6">
                    <div class="p-4 border-2 border-gray-100 rounded-2xl">
                        <img src="data:image/png;base64,{{ $order->pix_qr_code_base64 }}"
                             alt="QR Code PIX"
                             class="w-52 h-52">
                    </div>
                </div>
            @endif

            {{-- Copia e Cola --}}
            <div class="mb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 text-center">PIX Copia e Cola</p>
                <div class="flex gap-2">
                    <input type="text"
                           id="pix-code"
                           value="{{ $order->pix_qr_code }}"
                           readonly
                           class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-600 font-mono focus:outline-none">
                    <button onclick="copyPix()"
                            id="copy-btn"
                            class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-3 rounded-xl font-semibold text-sm transition flex-shrink-0">
                        Copiar
                    </button>
                </div>
            </div>

            <p class="text-xs text-center text-gray-400 mt-4">
                Total:
                <strong class="text-gray-700">R$ {{ number_format($order->total, 2, ',', '.') }}</strong>
            </p>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 mb-6 text-center">
            <p class="text-yellow-700 font-semibold">Pedido registrado!</p>
            <p class="text-yellow-600 text-sm mt-1">Aguardando geração do PIX. Entre em contato se necessário.</p>
        </div>
    @endif

    {{-- Itens do pedido --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Itens do Pedido</h3>
        <div class="space-y-2">
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">{{ $item->quantity }}x {{ $item->product_name }}</span>
                    <span class="font-medium text-gray-800">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
        <div class="border-t border-gray-100 mt-4 pt-4 flex justify-between font-bold">
            <span>Total</span>
            <span class="text-primary-700">R$ {{ number_format($order->total, 2, ',', '.') }}</span>
        </div>
    </div>

    {{-- Botão WhatsApp --}}
    <div class="bg-green-50 border border-green-100 rounded-2xl p-6 mb-6 text-center">
        <p class="text-sm text-gray-600 mb-4">
            Após realizar o pagamento, confirme seu pedido no WhatsApp para combinarmos a entrega.
        </p>
        <a href="{{ $whatsappUrl }}"
           target="_blank"
           class="inline-flex items-center gap-3 bg-green-500 hover:bg-green-600 text-white font-bold px-8 py-4 rounded-2xl transition text-base">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
            Confirmar Pedido no WhatsApp
        </a>
    </div>

    {{-- Ações --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('orders.index') }}"
           class="flex-1 text-center border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold py-3 rounded-2xl transition text-sm">
            Ver Meus Pedidos
        </a>
        <a href="{{ route('home') }}"
           class="flex-1 text-center bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-2xl transition text-sm">
            Continuar Comprando
        </a>
    </div>

</div>

@push('scripts')
<script>
    function copyPix() {
        const input = document.getElementById('pix-code');
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(() => {
            const btn = document.getElementById('copy-btn');
            btn.textContent = 'Copiado!';
            btn.classList.replace('bg-primary-600', 'bg-green-500');
            btn.classList.replace('hover:bg-primary-700', 'hover:bg-green-600');
            setTimeout(() => {
                btn.textContent = 'Copiar';
                btn.classList.replace('bg-green-500', 'bg-primary-600');
                btn.classList.replace('hover:bg-green-600', 'hover:bg-primary-700');
            }, 3000);
        });
    }

    // ─── Verificar status do pagamento a cada 10 segundos ────────────────────
    const orderId = {{ $order->id }};

    async function checkPaymentStatus() {
        try {
            const res  = await fetch(`/api/order-status/${orderId}`);
            const data = await res.json();

            if (data.status === 'approved') {
                clearInterval(statusInterval);
                document.body.innerHTML = `
                    <div style="display:flex;align-items:center;justify-content:center;min-height:100vh;font-family:sans-serif;text-align:center;padding:2rem;">
                        <div>
                            <div style="font-size:64px;margin-bottom:16px;">✅</div>
                            <h1 style="color:#1e40af;font-size:24px;font-weight:bold;margin-bottom:8px;">Pagamento Confirmado!</h1>
                            <p style="color:#6b7280;">Seu pedido foi aprovado. Redirecionando...</p>
                        </div>
                    </div>`;
                setTimeout(() => window.location.reload(), 2000);
            }
        } catch (e) {
            // silenciar erros de rede
        }
    }

    @if($order->status === 'pending' && $order->pix_qr_code)
        const statusInterval = setInterval(checkPaymentStatus, 10000);
    @endif
</script>
@endpush

@endsection