<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'min_qty_mix' => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'active'      => 'boolean',
        ], [
            'name.required'        => 'O nome é obrigatório.',
            'min_qty_mix.required' => 'A quantidade mínima é obrigatória.',
            'min_qty_mix.integer'  => 'A quantidade mínima deve ser um número inteiro.',
            'image.image'          => 'O arquivo deve ser uma imagem.',
            'image.max'            => 'A imagem deve ter no máximo 2MB.',
        ]);

        $data = [
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'min_qty_mix' => $request->min_qty_mix,
            'active'      => $request->boolean('active', true),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'min_qty_mix' => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'active'      => 'boolean',
        ], [
            'name.required'        => 'O nome é obrigatório.',
            'min_qty_mix.required' => 'A quantidade mínima é obrigatória.',
            'image.image'          => 'O arquivo deve ser uma imagem.',
            'image.max'            => 'A imagem deve ter no máximo 2MB.',
        ]);

        $data = [
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'min_qty_mix' => $request->min_qty_mix,
            'active'      => $request->boolean('active', true),
        ];

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Não é possível excluir uma categoria com produtos vinculados.');
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria excluída com sucesso!');
    }
}