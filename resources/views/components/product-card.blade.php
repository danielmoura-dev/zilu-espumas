<div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden group">

    {{-- Imagem --}}
    <a href="{{ route('shop.product', $product->slug) }}" class="block overflow-hidden aspect-[4/3]">
        @if($product->firstImage)
            <img src="{{ Storage::url($product->firstImage->path) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif
    </a>

    {{-- Info --}}
    <div class="p-4">
        <a href="{{ route('shop.product', $product->slug) }}">
            <h3 class="font-semibold text-gray-800 hover:text-primary-700 transition text-sm leading-snug mb-1 line-clamp-2">
                {{ $product->name }}
            </h3>
        </a>

        @if($product->min_qty > 1)
            <p class="text-xs text-primary-600 font-medium mb-2">Mín. {{ $product->min_qty }} unidades</p>
        @endif

        <div class="flex items-center justify-between mt-3">
            <div>
                <p class="text-xs text-gray-400">Preço unitário</p>
                <p class="text-lg font-bold text-gray-900">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
            </div>
            <a href="{{ route('shop.product', $product->slug) }}"
               class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                Ver mais
            </a>
        </div>

        @if(!$product->infinite_stock && $product->stock <= 10 && $product->stock > 0)
            <p class="text-xs text-orange-500 font-medium mt-2">⚠ Últimas {{ $product->stock }} unidades</p>
        @endif
        @if(!$product->infinite_stock && $product->stock === 0)
            <p class="text-xs text-red-500 font-medium mt-2">✕ Fora de estoque</p>
        @endif
    </div>
</div>