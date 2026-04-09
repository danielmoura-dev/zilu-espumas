<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'nullable|string|max:255',
            'image'  => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'link'   => 'nullable|url',
            'order'  => 'integer|min:0',
            'active' => 'boolean',
        ], [
            'image.required' => 'A imagem do banner é obrigatória.',
            'image.image'    => 'O arquivo deve ser uma imagem.',
            'image.max'      => 'A imagem deve ter no máximo 4MB.',
            'link.url'       => 'Informe uma URL válida.',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title'  => $request->title,
            'image'  => $path,
            'link'   => $request->link,
            'order'  => $request->order ?? Banner::max('order') + 1,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner adicionado com sucesso!');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image);
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner removido com sucesso!');
    }

    public function toggleActive(Banner $banner)
    {
        $banner->update(['active' => !$banner->active]);
        return back()->with('success', 'Status do banner atualizado!');
    }
}