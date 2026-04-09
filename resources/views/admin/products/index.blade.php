@extends('layouts.admin')

@section('title', 'Produtos')
@section('page-title', 'Produtos')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-500 text-sm">{{ $products->total() }} produto(s) cadastrado(s)</p>
        <a href="{{ route('admin.products.create') }}"
           class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
            + Novo Produto
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4">Produto</th>
                    <th class="px-6 py-4">Categoria</th>
                    <th class="px-6 py-4">Preço</th>
                    <th class="px-6 py-4">Estoque</th>
                    <th class="px-6 py-4">Qtd. Mín.</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->firstImage)
                                    <img src="{{ Storage::url($product->firstImage->path) }}" class="w-12 h-12 rounded-xl object-cover">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $product->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->category->name }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-800">R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $product->infinite_stock ? '∞ Ilimitado' : $product->stock . ' un.' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->min_qty }} un.</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $product->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $product->active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-sm text-primary-600 hover:underline font-medium">Editar</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Confirma a exclusão deste produto?')">
                                    @csrf @method('DELETE')
                                    <button class="text-sm text-red-500 hover:underline font-medium">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">
                            Nenhum produto cadastrado ainda.
                            <a href="{{ route('admin.products.create') }}" class="text-primary-600 hover:underline">Criar primeiro produto</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection