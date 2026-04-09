<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'firstImage'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'min_qty'        => 'required|integer|min:1',
            'stock'          => 'required_if:infinite_stock,false|integer|min:0',
            'infinite_stock' => 'boolean',
            'active'         => 'boolean',
            'images'         => 'nullable|array|max:4',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'category_id.required' => 'Selecione uma categoria.',
            'name.required'        => 'O nome é obrigatório.',
            'price.required'       => 'O preço é obrigatório.',
            'price.numeric'        => 'O preço deve ser um número.',
            'min_qty.required'     => 'A quantidade mínima é obrigatória.',
            'images.max'           => 'Máximo de 4 imagens permitidas.',
            'images.*.image'       => 'Todos os arquivos devem ser imagens.',
            'images.*.max'         => 'Cada imagem deve ter no máximo 2MB.',
        ]);

        $product = Product::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description,
            'price'          => $request->price,
            'min_qty'        => $request->min_qty,
            'stock'          => $request->boolean('infinite_stock') ? 0 : $request->stock,
            'infinite_stock' => $request->boolean('infinite_stock'),
            'active'         => $request->boolean('active', true),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'order'      => $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produto criado com sucesso!');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('active', true)->orderBy('name')->get();
        $product->load('images');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'min_qty'        => 'required|integer|min:1',
            'stock'          => 'required_if:infinite_stock,false|integer|min:0',
            'infinite_stock' => 'boolean',
            'active'         => 'boolean',
            'images'         => 'nullable|array',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'category_id.required' => 'Selecione uma categoria.',
            'name.required'        => 'O nome é obrigatório.',
            'price.required'       => 'O preço é obrigatório.',
            'images.*.image'       => 'Todos os arquivos devem ser imagens.',
            'images.*.max'         => 'Cada imagem deve ter no máximo 2MB.',
        ]);

        $product->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description,
            'price'          => $request->price,
            'min_qty'        => $request->min_qty,
            'stock'          => $request->boolean('infinite_stock') ? 0 : $request->stock,
            'infinite_stock' => $request->boolean('infinite_stock'),
            'active'         => $request->boolean('active', true),
        ]);

        if ($request->hasFile('images')) {
            $currentCount = $product->images()->count();
            $newCount     = count($request->file('images'));

            if ($currentCount + $newCount > 4) {
                return back()->with('error', 'O produto já possui ' . $currentCount . ' imagem(ns). Você pode adicionar no máximo ' . (4 - $currentCount) . ' imagem(ns) a mais.');
            }

            $lastOrder = $product->images()->max('order') ?? -1;

            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'order'      => $lastOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroyImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Imagem removida com sucesso!');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}