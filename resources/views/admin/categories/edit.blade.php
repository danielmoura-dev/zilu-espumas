@extends('layouts.admin')

@section('title', 'Editar Categoria')
@section('page-title', 'Editar Categoria')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Categoria *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                           class="w-full px-4 py-3 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade Mínima por Mix *</label>
                    <input type="number" name="min_qty_mix" value="{{ old('min_qty_mix', $category->min_qty_mix) }}" min="0"
                           class="w-full px-4 py-3 rounded-xl border @error('min_qty_mix') border-red-400 bg-red-50 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    @error('min_qty_mix') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Imagem Atual</label>
                    @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" class="w-32 h-32 object-cover rounded-xl mb-3">
                    @else
                        <p class="text-sm text-gray-400 mb-3">Nenhuma imagem cadastrada.</p>
                    @endif
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nova Imagem</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-600">
                    @error('image') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" id="active" value="1"
                           {{ old('active', $category->active) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="active" class="text-sm text-gray-700 cursor-pointer">Categoria ativa</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Salvar Alterações
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                       class="border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-6 py-3 rounded-xl transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection