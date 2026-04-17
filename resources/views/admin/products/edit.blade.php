@extends('layouts.admin')

@section('title', 'Editar Produto')
@section('page-title', 'Editar Produto')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Produto *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                               class="w-full px-4 py-3 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria *</label>
                        <select name="category_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Preço (R$) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0"
                               class="w-full px-4 py-3 rounded-xl border @error('price') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade Mínima por Produto *</label>
                        <input type="number" name="min_qty" value="{{ old('min_qty', $product->min_qty) }}" min="1"
                               class="w-full px-4 py-3 rounded-xl border @error('min_qty') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('min_qty') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estoque</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" id="stock-input"
                               {{ $product->infinite_stock ? 'disabled' : '' }}
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $product->infinite_stock ? 'opacity-50' : '' }}">
                        @error('stock') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 flex items-center gap-3">
                        <input type="hidden" name="infinite_stock" value="0">
                        <input type="checkbox" name="infinite_stock" id="infinite_stock" value="1"
                               {{ old('infinite_stock', $product->infinite_stock) ? 'checked' : '' }}
                               onchange="toggleStock(this)"
                               class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="infinite_stock" class="text-sm text-gray-700 cursor-pointer">Estoque ilimitado</label>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none">{{ old('description', $product->description) }}</textarea>
                    </div>

                    {{-- Imagens existentes --}}
                    @if($product->images->count() > 0)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Imagens Atuais ({{ $product->images->count() }}/4)</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($product->images as $image)
                                    <div class="relative group">
                                        <img src="{{ Storage::url($image->path) }}" class="w-24 h-24 object-cover rounded-xl">
                                        <button type="button"
                                                onclick="if(confirm('Remover esta imagem?')) document.getElementById('delete-image-{{ $image->id }}').submit()"
                                                class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                            ✕
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($product->images->count() < 4)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Adicionar Imagens ({{ 4 - $product->images->count() }} restante(s))
                            </label>
                            <input type="file" name="images[]" id="images-input" multiple accept="image/*"
                                   onchange="initImageCropper(this)"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-600">
                            @error('images.*') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div class="md:col-span-2 flex items-center gap-3">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" id="active" value="1"
                               {{ old('active', $product->active) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="active" class="text-sm text-gray-700 cursor-pointer">Produto ativo</label>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Salvar Alterações
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                       class="border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Forms de exclusão de imagem (fora do form principal para evitar forms aninhados) --}}
    @foreach($product->images as $image)
        <form id="delete-image-{{ $image->id }}" method="POST"
              action="{{ route('admin.products.images.destroy', $image) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
    @endforeach

    @include('admin.partials.image-crop-modal')

    @push('scripts')
    <script>
        function toggleStock(checkbox) {
            const stockInput = document.getElementById('stock-input');
            stockInput.disabled = checkbox.checked;
            stockInput.classList.toggle('opacity-50', checkbox.checked);
        }
    </script>
    @endpush
@endsection