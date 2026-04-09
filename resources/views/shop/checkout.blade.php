@extends('layouts.app')

@section('title', 'Checkout — Zilu Espumas')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-2xl font-bold text-gray-800 mb-8">Finalizar Pedido</h1>

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Formulário --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Dados fiscais / contato --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                        <div class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center text-primary-700 font-black text-sm">1</div>
                        Dados de Contato e Fiscais
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
                            <input type="text" name="cnpj" value="{{ old('cnpj', $user->cnpj) }}"
                                   placeholder="00.000.000/0001-00"
                                   class="w-full px-4 py-3 rounded-xl border @error('cnpj') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('cnpj') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Inscrição Estadual</label>
                            <input type="text" name="inscricao_estadual" value="{{ old('inscricao_estadual', $user->inscricao_estadual) }}"
                                   placeholder="000.000.000.000"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Empresa</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}"
                                   placeholder="Razão Social"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telefone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="(85) 9 9999-9999"
                                   class="w-full px-4 py-3 rounded-xl border @error('phone') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>

                {{-- Endereço de entrega --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                        <div class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center text-primary-700 font-black text-sm">2</div>
                        Endereço de Entrega
                    </h2>

                    {{-- Endereço salvo --}}
                    @if($defaultAddress)
                        <div class="bg-primary-50 border border-primary-100 rounded-xl p-4 mb-4 flex items-start justify-between gap-4">
                            <div class="text-sm text-primary-800">
                                <p class="font-semibold mb-1">Endereço salvo:</p>
                                <p>{{ $defaultAddress->contact_name }} — {{ $defaultAddress->street }}, {{ $defaultAddress->number }}</p>
                                <p>{{ $defaultAddress->neighborhood }}, {{ $defaultAddress->city }}/{{ $defaultAddress->state }}</p>
                            </div>
                            <button type="button" onclick="useDefaultAddress()"
                                    class="text-xs text-primary-600 font-semibold hover:underline flex-shrink-0">
                                Usar este
                            </button>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome de quem vai receber *</label>
                            <input type="text" name="contact_name" id="contact_name"
                                   value="{{ old('contact_name', $defaultAddress?->contact_name) }}"
                                   placeholder="Nome completo"
                                   class="w-full px-4 py-3 rounded-xl border @error('contact_name') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('contact_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                            <input type="text" name="zip_code" id="zip_code"
                                   value="{{ old('zip_code', $defaultAddress?->zip_code) }}"
                                   placeholder="00000-000"
                                   maxlength="9"
                                   onblur="fetchCep(this.value)"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Estado (UF) *</label>
                            <input type="text" name="state" id="state"
                                   value="{{ old('state', $defaultAddress?->state) }}"
                                   placeholder="CE" maxlength="2"
                                   class="w-full px-4 py-3 rounded-xl border @error('state') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 uppercase">
                            @error('state') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rua / Logradouro *</label>
                            <input type="text" name="street" id="street"
                                   value="{{ old('street', $defaultAddress?->street) }}"
                                   placeholder="Nome da rua, avenida..."
                                   class="w-full px-4 py-3 rounded-xl border @error('street') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('street') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Número *</label>
                            <input type="text" name="number" id="number"
                                   value="{{ old('number', $defaultAddress?->number) }}"
                                   placeholder="123"
                                   class="w-full px-4 py-3 rounded-xl border @error('number') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('number') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bairro *</label>
                            <input type="text" name="neighborhood" id="neighborhood"
                                   value="{{ old('neighborhood', $defaultAddress?->neighborhood) }}"
                                   placeholder="Nome do bairro"
                                   class="w-full px-4 py-3 rounded-xl border @error('neighborhood') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('neighborhood') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cidade *</label>
                            <input type="text" name="city" id="city"
                                   value="{{ old('city', $defaultAddress?->city) }}"
                                   placeholder="Nome da cidade"
                                   class="w-full px-4 py-3 rounded-xl border @error('city') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('city') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Referência (opcional)</label>
                            <input type="text" name="reference" id="reference"
                                   value="{{ old('reference', $defaultAddress?->reference) }}"
                                   placeholder="Próximo ao mercado X, portão azul..."
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>

                        <div class="md:col-span-2 flex items-center gap-3">
                            <input type="hidden" name="save_address" value="0">
                            <input type="checkbox" name="save_address" id="save_address" value="1" checked
                                   class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <label for="save_address" class="text-sm text-gray-700 cursor-pointer">
                                Salvar este endereço para próximas compras
                            </label>
                        </div>

                    </div>
                </div>

                {{-- Frete --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                        <div class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center text-primary-700 font-black text-sm">3</div>
                        Opção de Frete
                    </h2>

                    <div class="flex items-start gap-3 p-4 border border-gray-200 rounded-xl">
                        <input type="hidden" name="interstate_shipping" value="0">
                        <input type="checkbox" name="interstate_shipping" id="interstate_shipping" value="1"
                               class="w-4 h-4 mt-0.5 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <div>
                            <label for="interstate_shipping" class="text-sm font-semibold text-gray-800 cursor-pointer">
                                Frete Interestadual
                            </label>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Para entregas fora do estado. O valor do frete será combinado via WhatsApp após a confirmação do pedido.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Resumo --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">

                    <h2 class="font-bold text-gray-800 text-lg mb-5">Resumo</h2>

                    <div class="space-y-3 mb-4 max-h-64 overflow-y-auto pr-1">
                        @foreach($cartItems as $item)
                            <div class="flex gap-3">
                                @if($item['image'])
                                    <img src="{{ Storage::url($item['image']) }}"
                                         class="w-12 h-12 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex-shrink-0"></div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-gray-800 line-clamp-2">{{ $item['name'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $item['quantity'] }}x R$ {{ number_format($item['price'], 2, ',', '.') }}</p>
                                </div>
                                <p class="text-xs font-semibold text-gray-800 flex-shrink-0">
                                    R$ {{ number_format($item['subtotal'], 2, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-4 mb-2">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>Subtotal</span>
                            <span>R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 mb-4">
                            <span>Frete</span>
                            <span class="text-primary-600 font-medium">A combinar</span>
                        </div>
                        <div class="flex justify-between font-bold text-gray-900 text-lg">
                            <span>Total</span>
                            <span>R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Pagamento PIX --}}
                    <div class="bg-gray-50 rounded-xl p-3 mb-5 flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-green-600" viewBox="0 0 512 512" fill="currentColor">
                                <path d="M242.4 292.5C247.8 287.1 255.1 284.3 262.5 284.3C269.9 284.3 277.2 287.1 282.6 292.5L358.3 368.1C363.7 373.5 366.5 380.8 366.5 388.2C366.5 395.6 363.7 402.9 358.3 408.3L282.6 483.9C277.2 489.3 269.9 492.2 262.5 492.2C255.1 492.2 247.8 489.3 242.4 483.9L166.7 408.3C161.3 402.9 158.5 395.6 158.5 388.2C158.5 380.8 161.3 373.5 166.7 368.1L242.4 292.5zM166.7 103.7C161.3 98.3 158.5 90.1 158.5 83.56C158.5 75.16 161.3 67.86 166.7 62.46L242.4 -13.2C247.8 -18.6 255.1 -21.4 262.5 -21.4C269.9 -21.4 277.2 -18.6 282.6 -13.2L358.3 62.46C363.7 67.86 366.5 75.16 366.5 83.56C366.5 90.1 363.7 98.3 358.3 103.7L282.6 179.4C277.2 184.8 269.9 187.6 262.5 187.6C255.1 187.6 247.8 184.8 242.4 179.4L166.7 103.7zM-13.2 242.4C-18.6 247.8 -21.4 255.1 -21.4 262.5C-21.4 269.9 -18.6 277.2 -13.2 282.6L62.46 358.3C67.86 363.7 75.16 366.5 83.56 366.5C90.1 366.5 98.3 363.7 103.7 358.3L179.4 282.6C184.8 277.2 187.6 269.9 187.6 262.5C187.6 255.1 184.8 247.8 179.4 242.4L103.7 166.7C98.3 161.3 90.1 158.5 83.56 158.5C75.16 158.5 67.86 161.3 62.46 166.7L-13.2 242.4zM437.1 166.7C431.7 161.3 424.4 158.5 417 158.5C409.6 158.5 402.3 161.3 396.9 166.7L321.2 242.4C315.8 247.8 312.1 255.1 312.1 262.5C312.1 269.9 315.8 277.2 321.2 282.6L396.9 358.3C402.3 363.7 409.6 366.5 417 366.5C424.4 366.5 431.7 363.7 437.1 358.3L512.8 282.6C518.2 277.2 521 269.9 521 262.5C521 255.1 518.2 247.8 512.8 242.4L437.1 166.7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Pagamento via PIX</p>
                            <p class="text-xs text-gray-500">QR Code gerado após confirmar</p>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-2xl transition text-base">
                        Gerar PIX e Confirmar Pedido
                    </button>

                    <a href="{{ route('cart.index') }}"
                       class="block text-center text-sm text-gray-400 hover:text-primary-600 mt-4 transition">
                        ← Voltar ao carrinho
                    </a>

                </div>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
    // ─── Auto-preencher endereço via CEP ──────────────────────────────────────
    async function fetchCep(cep) {
        cep = cep.replace(/\D/g, '');
        if (cep.length !== 8) return;

        try {
            const res  = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
            const data = await res.json();
            if (data.erro) return;

            document.getElementById('street').value       = data.logradouro || '';
            document.getElementById('neighborhood').value = data.bairro || '';
            document.getElementById('city').value         = data.localidade || '';
            document.getElementById('state').value        = data.uf || '';
        } catch (e) {
            console.error('Erro ao buscar CEP:', e);
        }
    }

    // ─── Usar endereço padrão salvo ───────────────────────────────────────────
    function useDefaultAddress() {
        @if($defaultAddress)
            document.getElementById('contact_name').value  = @json($defaultAddress->contact_name);
            document.getElementById('street').value        = @json($defaultAddress->street);
            document.getElementById('number').value        = @json($defaultAddress->number);
            document.getElementById('neighborhood').value  = @json($defaultAddress->neighborhood);
            document.getElementById('city').value          = @json($defaultAddress->city);
            document.getElementById('state').value         = @json($defaultAddress->state);
            document.getElementById('zip_code').value      = @json($defaultAddress->zip_code ?? '');
            document.getElementById('reference').value     = @json($defaultAddress->reference ?? '');
        @endif
    }
</script>
@endpush

@endsection