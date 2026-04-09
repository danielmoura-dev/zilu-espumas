@extends('layouts.app')

@section('title', 'Zilu Espumas — Qualidade e Conforto')

@section('content')

    {{-- Banner rotativo --}}
    @if($banners->count() > 0)
        <section class="relative overflow-hidden bg-primary-900" id="banner-slider">
            <div class="flex transition-transform duration-500 ease-in-out" id="banner-track">
                @foreach($banners as $banner)
                    <div class="min-w-full relative">
                        @if($banner->link)
                            <a href="{{ $banner->link }}">
                        @endif
                            <img src="{{ Storage::url($banner->image) }}"
                                 alt="{{ $banner->title ?? 'Banner' }}"
                                 class="w-full h-56 sm:h-72 md:h-96 object-cover">
                        @if($banner->link)
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($banners->count() > 1)
                {{-- Setas --}}
                <button onclick="bannerPrev()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/30 hover:bg-black/50 text-white rounded-full flex items-center justify-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button onclick="bannerNext()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/30 hover:bg-black/50 text-white rounded-full flex items-center justify-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                {{-- Dots --}}
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2">
                    @foreach($banners as $i => $banner)
                        <button onclick="bannerGoTo({{ $i }})"
                                class="banner-dot w-2.5 h-2.5 rounded-full transition {{ $i === 0 ? 'bg-white' : 'bg-white/40' }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </section>
    @else
        {{-- Banner placeholder se não houver banners --}}
        <section class="bg-gradient-to-r from-primary-800 to-primary-600 py-20 px-4 text-center text-white">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Bem-vindo à Zilu Espumas</h1>
            <p class="text-primary-200 text-lg mb-8">Qualidade e conforto para o seu negócio</p>
            <a href="#categorias" class="bg-white text-primary-700 font-bold px-8 py-3 rounded-xl hover:bg-primary-50 transition">
                Ver Produtos
            </a>
        </section>
    @endif

    {{-- Diferenciais --}}
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div class="flex flex-col items-center gap-2 p-4">
                    <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Pagamento Seguro</p>
                    <p class="text-xs text-gray-400">via PIX</p>
                </div>
                <div class="flex flex-col items-center gap-2 p-4">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Qualidade Garantida</p>
                    <p class="text-xs text-gray-400">Produtos selecionados</p>
                </div>
                <div class="flex flex-col items-center gap-2 p-4">
                    <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Entrega Rápida</p>
                    <p class="text-xs text-gray-400">Para todo o Brasil</p>
                </div>
                <div class="flex flex-col items-center gap-2 p-4">
                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Suporte via WhatsApp</p>
                    <p class="text-xs text-gray-400">Atendimento ágil</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Categorias com produtos --}}
    <section id="categorias" class="max-w-7xl mx-auto px-4 py-12">

        @forelse($categories as $category)
            @if($category->products->count() > 0)
                <div class="mb-14">

                    {{-- Cabeçalho da categoria --}}
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            @if($category->image)
                                <img src="{{ Storage::url($category->image) }}" class="w-10 h-10 rounded-xl object-cover">
                            @else
                                <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">{{ $category->name }}</h2>
                                @if($category->min_qty_mix > 0)
                                    <p class="text-xs text-primary-600 font-medium">Mínimo {{ $category->min_qty_mix }} unidades (mix de produtos)</p>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('shop.category', $category->slug) }}"
                           class="text-sm font-semibold text-primary-600 hover:text-primary-800 transition flex items-center gap-1">
                            Ver todos
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Grid de produtos (máx 3) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($category->products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>

                </div>
            @endif
        @empty
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Em breve!</h3>
                <p class="text-gray-400">Nossos produtos estão sendo cadastrados.</p>
            </div>
        @endforelse

    </section>

@endsection

@push('scripts')
<script>
    // ─── Banner Slider ─────────────────────────────────────────────────────────
    let currentSlide = 0;
    const totalSlides = {{ $banners->count() }};

    function updateSlider() {
        const track = document.getElementById('banner-track');
        if (!track) return;
        track.style.transform = `translateX(-${currentSlide * 100}%)`;

        document.querySelectorAll('.banner-dot').forEach((dot, i) => {
            dot.classList.toggle('bg-white', i === currentSlide);
            dot.classList.toggle('bg-white/40', i !== currentSlide);
        });
    }

    function bannerNext() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlider();
    }

    function bannerPrev() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSlider();
    }

    function bannerGoTo(index) {
        current