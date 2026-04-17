@extends('layouts.admin')

@section('title', 'Novo Produto')
@section('page-title', 'Novo Produto')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Produto *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full px-4 py-3 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria *</label>
                        <select name="category_id"
                                class="w-full px-4 py-3 rounded-xl border @error('category_id') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Selecione...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Preço (R$) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0"
                               class="w-full px-4 py-3 rounded-xl border @error('price') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade Mínima por Produto *</label>
                        <input type="number" name="min_qty" value="{{ old('min_qty', 1) }}" min="1"
                               class="w-full px-4 py-3 rounded-xl border @error('min_qty') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-400">Ex: 100 = cliente precisa adicionar no mínimo 100 un. deste produto.</p>
                        @error('min_qty') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estoque</label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" id="stock-input"
                               class="w-full px-4 py-3 rounded-xl border @error('stock') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('stock') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 flex items-center gap-3">
                        <input type="hidden" name="infinite_stock" value="0">
                        <input type="checkbox" name="infinite_stock" id="infinite_stock" value="1"
                               {{ old('infinite_stock') ? 'checked' : '' }}
                               onchange="toggleStock(this)"
                               class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="infinite_stock" class="text-sm text-gray-700 cursor-pointer">
                            Estoque ilimitado (não gerenciar estoque)
                        </label>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Imagens do Produto (máx. 4)</label>
                        <input type="file" name="images[]" id="images-input" multiple accept="image/*"
                               onchange="initImageCropper(this)"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-600">
                        @error('images') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        @error('images.*') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 flex items-center gap-3">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" id="active" value="1"
                               {{ old('active', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="active" class="text-sm text-gray-700 cursor-pointer">Produto ativo (visível na loja)</label>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Criar Produto
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                       class="border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    @include('admin.partials.image-crop-modal')

    @push('scripts')
    <script>
        function toggleStock(checkbox) {
            const stockInput = document.getElementById('stock-input');
            stockInput.disabled = checkbox.checked;
            stockInput.classList.toggle('opacity-50', checkbox.checked);
        }
        toggleStock(document.getElementById('infinite_stock'));
    </script>
    @endpush
@endsection