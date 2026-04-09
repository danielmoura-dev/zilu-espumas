@extends('layouts.app')

@section('title', $product->name . ' — Zilu Espumas')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-10">

        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
            <span>/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-primary-600">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-gray-700 font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-16">

            {{-- Galeria de imagens --}}
            <div>
                {{-- Imagem principal --}}
                <div class="bg-gray-100 rounded-2xl overflow-hidden mb-3 aspect-square">
                    @if($product->images->count() > 0)
                        <img id="main-image"
                             src="{{ Storage::url($product->images->first()->path) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if($product->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        @foreach($product->images as $image)
                            <button onclick="changeImage('{{ Storage::url($image->path) }}')"
                                    class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 border-transparent hover:border-primary-500 transition">
                                <img src="{{ Storage::url($image->path) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Detalhes --}}
            <div>
                <div class="mb-2">
                    <a href="{{ route('shop.category', $product->category->slug) }}"
                       class="text-xs font-semibold text-primary-600 uppercase tracking-wider hover:underline">
                        {{ $product->category->name }}
                    </a>
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>

                {{-- Preço --}}
                <div class="bg-primary-50 border border-primary-100 rounded-2xl p-4 mb-6">
                    <p class="text-sm text-primary-600 font-medium mb-1">Preço unitário</p>
                    <p class="text-3xl font-black text-primary-800">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                </div>

                {{-- Regras de quantidade --}}
                <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 mb-6 space-y-2">
                    @if($product->min_qty > 1)
                        <div class="flex items-start gap-2 text-sm text-amber-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Quantidade mínima deste produto: <strong>{{ $product->min_qty }} unidades</strong></span>
                        </div>
                    @endif
                    @if($product->category->min_qty_mix > 0)
                        <div class="flex items-start gap-2 text-sm text-amber-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Mínimo por categoria "{{ $product->category->name }}": <strong>{{ $product->category->min_qty_mix }} unidades</strong> (pode misturar com outros produtos da mesma categoria)</span>
                        </div>
                    @endif
                </div>

                {{-- Estoque --}}
                @if(!$product->infinite_stock)
                    @if($product->stock > 10)
                        <p class="text-sm text-green-600 font-medium mb-4">✓ Em estoque</p>
                    @elseif($product->stock > 0)
                        <p class="text-sm text-orange-500 font-medium mb-4">⚠ Últimas {{ $product->stock }} unidades</p>
                    @else
                        <p class="text-sm text-red-500 font-medium mb-4">✕ Fora de estoque</p>
                    @endif
                @else
                    <p class="text-sm text-green-600 font-medium mb-4">✓ Disponível</p>
                @endif

                {{-- Formulário adicionar ao carrinho --}}
                @if($product->infinite_stock || $product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Quantidade</label>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="decreaseQty()"
                                        class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition text-gray-600 font-bold text-lg">
                                    −
                                </button>
                                <input type="number" name="quantity" id="qty-input"
                                       value="{{ $product->min_qty }}"
                                       min="{{ $product->min_qty }}"
                                       class="w-20 text-center border border-gray-200 rounded-xl py-2.5 font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                <button type="button" onclick="increaseQty()"
                                        class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition text-gray-600 font-bold text-lg">
                                    +
                                </button>
                            </div>
                        </div>

                        {{-- Total estimado --}}
                        <div class="bg-gray-50 rounded-xl p-3 text-sm text-gray-600">
                            Total estimado:
                            <span id="total-price" class="font-bold text-gray-900">
                                R$ {{ number_format($product->price * $product->min_qty, 2, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit"
                                class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-2xl transition text-base flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Adicionar ao Carrinho
                        </button>
                    </form>
                @endif

                {{-- Descrição --}}
                @if($product->description)
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Descrição</h3>
                        <div class="text-sm text-gray-600 leading-relaxed prose max-w-none">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Produtos relacionados --}}
        @if($related->count() > 0)
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-6">Produtos Relacionados</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($related as $rel)
                        @include('components.product-card', ['product' => $rel])
                    @endforeach
                </div>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
<script>
    const unitPrice = {{ $product->price }};
    const minQty    = {{ $product->min_qty }};

    function changeImage(src) {
        document.getElementById('main-image').src = src;
    }

    function getQty() {
        return parseInt(document.getElementById('qty-input').value) || minQty;
    }

    function updateTotal() {
        const qty   = getQty();
        const total = (unitPrice * qty).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('total-price').textContent = 'R$ ' + total;
    }

    function increaseQty() {
        const input = document.getElementById('qty-input');
        input.value = getQty() + 1;
        updateTotal();
    }

    function decreaseQty() {
        const input = document.getElementById('qty-input');
        const newVal = getQty() - 1;
        input.value = newVal >= minQty ? newVal : minQty;
        updateTotal();
    }

    document.getElementById('qty-input')?.addEventListener('input', updateTotal);
</script>
@endpush