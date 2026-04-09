@extends('layouts.app')

@section('title', 'Carrinho — Zilu Espumas')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-2xl font-bold text-gray-800 mb-8">Meu Carrinho</h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cartItems) > 0)

        {{-- Erros de validação das regras de quantidade --}}
        @if(count($errors) > 0)
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-sm font-semibold text-amber-700 mb-2">⚠ Atenção — Regras de quantidade não atendidas:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors as $error)
                        <li class="text-sm text-amber-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Lista de itens --}}
            <div class="lg:col-span-2 space-y-4">

                @foreach($cartItems as $productId => $item)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex gap-4">

                        {{-- Imagem --}}
                        <a href="{{ route('shop.product', $item['slug']) }}" class="flex-shrink-0">
                            @if($item['image'])
                                <img src="{{ Storage::url($item['image']) }}"
                                     alt="{{ $item['name'] }}"
                                     class="w-20 h-20 rounded-xl object-cover">
                            @else
                                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </a>

                        {{-- Detalhes --}}
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('shop.product', $item['slug']) }}"
                               class="text-sm font-semibold text-gray-800 hover:text-primary-700 line-clamp-2">
                                {{ $item['name'] }}
                            </a>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $item['category_name'] }}</p>
                            <p class="text-xs text-primary-600 mt-0.5">Mín. {{ $item['min_qty'] }} un. por produto</p>

                            <div class="flex items-center justify-between mt-3 flex-wrap gap-3">

                                {{-- Controle de quantidade --}}
                                <form action="{{ route('cart.update', $productId) }}" method="POST"
                                      class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <button type="button"
                                            onclick="this.closest('form').querySelector('input').value = Math.max({{ $item['min_qty'] }}, parseInt(this.closest('form').querySelector('input').value) - 1); this.closest('form').submit()"
                                            class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-gray-50 text-gray-600 font-bold transition">
                                        −
                                    </button>
                                    <input type="number" name="quantity"
                                           value="{{ $item['quantity'] }}"
                                           min="{{ $item['min_qty'] }}"
                                           onchange="this.closest('form').submit()"
                                           class="w-16 text-center border border-gray-200 rounded-lg py-1.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    <button type="button"
                                            onclick="this.closest('form').querySelector('input').value = parseInt(this.closest('form').querySelector('input').value) + 1; this.closest('form').submit()"
                                            class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-gray-50 text-gray-600 font-bold transition">
                                        +
                                    </button>
                                </form>

                                {{-- Preço --}}
                                <div class="text-right">
                                    <p class="text-xs text-gray-400">R$ {{ number_format($item['price'], 2, ',', '.') }} × {{ $item['quantity'] }}</p>
                                    <p class="text-base font-bold text-gray-900">R$ {{ number_format($item['subtotal'], 2, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Remover --}}
                        <form action="{{ route('cart.remove', $productId) }}" method="POST" class="flex-shrink-0">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Remover este item?')"
                                    class="w-8 h-8 text-gray-300 hover:text-red-500 transition flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>

                    </div>
                @endforeach

                {{-- Limpar carrinho --}}
                <div class="flex justify-end">
                    <form action="{{ route('cart.clear') }}" method="POST"
                          onsubmit="return confirm('Deseja esvaziar o carrinho?')">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-400 hover:text-red-600 transition">
                            Esvaziar carrinho
                        </button>
                    </form>
                </div>
            </div>

            {{-- Resumo --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                    <h2 class="font-bold text-gray-800 text-lg mb-6">Resumo do Pedido</h2>

                    <div class="space-y-3 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 truncate mr-2">{{ $item['name'] }} ({{ $item['quantity'] }}x)</span>
                                <span class="text-gray-800 font-medium flex-shrink-0">R$ {{ number_format($item['subtotal'], 2, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="flex justify-between font-bold text-gray-900 text-lg">
                            <span>Total</span>
                            <span>R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">+ Frete a combinar</p>
                    </div>

                    @if(count($errors) > 0)
                        <div class="w-full bg-gray-200 text-gray-400 font-semibold py-4 rounded-2xl text-center text-sm cursor-not-allowed">
                            Corrija os itens acima para continuar
                        </div>
                    @else
                        @auth
                            <a href="{{ route('checkout.index') }}"
                               class="block w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-2xl text-center transition">
                                Finalizar Pedido
                            </a>
                        @else
                            <a href="{{ route('auth.login') }}?redirect=checkout"
                               class="block w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-2xl text-center transition">
                                Entrar para Finalizar
                            </a>
                            <p class="text-center text-xs text-gray-400 mt-3">
                                Não tem conta?
                                <a href="{{ route('auth.register') }}" class="text-primary-600 hover:underline">Cadastre-se</a>
                            </p>
                        @endauth
                    @endif

                    <a href="{{ route('home') }}"
                       class="block text-center text-sm text-gray-400 hover:text-primary-600 mt-4 transition">
                        ← Continuar comprando
                    </a>
                </div>
            </div>

        </div>

    @else

        {{-- Carrinho vazio --}}
        <div class="text-center py-24">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Seu carrinho está vazio</h2>
            <p class="text-gray-400 mb-8">Adicione produtos para continuar</p>
            <a href="{{ route('home') }}"
               class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-3 rounded-2xl transition">
                Ver Produtos
            </a>
        </div>

    @endif

</div>
@endsection