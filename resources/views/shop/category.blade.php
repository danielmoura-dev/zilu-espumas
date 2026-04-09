@extends('layouts.app')

@section('title', $category->name . ' — Zilu Espumas')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-10">

        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Home</a>
            <span>/</span>
            <span class="text-gray-700 font-medium">{{ $category->name }}</span>
        </nav>

        {{-- Cabeçalho --}}
        <div class="flex items-center gap-4 mb-8">
            @if($category->image)
                <img src="{{ Storage::url($category->image) }}" class="w-14 h-14 rounded-2xl object-cover">
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h1>
                @if($category->min_qty_mix > 0)
                    <p class="text-sm text-primary-600 font-medium mt-1">
                        ⚡ Quantidade mínima: {{ $category->min_qty_mix }} unidades (pode misturar produtos desta categoria)
                    </p>
                @endif
            </div>
        </div>

        {{-- Grid --}}
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-20">
                <p class="text-gray-400">Nenhum produto nesta categoria ainda.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block text-primary-600 hover:underline text-sm">← Voltar à Home</a>
            </div>
        @endif
    </div>
@endsection