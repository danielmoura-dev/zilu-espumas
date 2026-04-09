@extends('layouts.admin')

@section('title', 'Banners')
@section('page-title', 'Banners')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Formulário de upload --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h3 class="font-semibold text-gray-800 mb-6">Adicionar Novo Banner</h3>
            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Título (opcional)</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Imagem do Banner *</label>
                    <input type="file" name="image" accept="image/*" required
                           class="w-full px-4 py-3 rounded-xl border @error('image') border-red-400 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-600">
                    <p class="mt-1 text-xs text-gray-400">Recomendado: 1920x600px. Máx. 4MB.</p>
                    @error('image') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link (opcional)</label>
                    <input type="url" name="link" value="{{ old('link') }}" placeholder="https://..."
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    @error('link') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" id="active" value="1" checked
                           class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="active" class="text-sm text-gray-700 cursor-pointer">Ativo (visível na home)</label>
                </div>

                <button type="submit"
                        class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-xl transition">
                    Adicionar Banner
                </button>
            </form>
        </div>

        {{-- Lista de banners --}}
        <div class="space-y-4">
            <h3 class="font-semibold text-gray-800">Banners Cadastrados ({{ $banners->count() }})</h3>

            @forelse($banners as $banner)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <img src="{{ Storage::url($banner->image) }}" class="w-full h-32 object-cover">
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $banner->title ?? 'Sem título' }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium mt-1
                                {{ $banner->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $banner->active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                                @csrf @method('PATCH')
                                <button class="text-sm text-primary-600 hover:underline">
                                    {{ $banner->active ? 'Desativar' : 'Ativar' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}"
                                  onsubmit="return confirm('Remover este banner?')">
                                @csrf @method('DELETE')
                                <button class="text-sm text-red-500 hover:underline">Remover</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <p class="text-gray-400 text-sm">Nenhum banner cadastrado ainda.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection