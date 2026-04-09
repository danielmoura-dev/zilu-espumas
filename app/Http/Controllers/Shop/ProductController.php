<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('active', true)
            ->with(['images', 'category'])
            ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('active', true)
            ->with('firstImage')
            ->take(4)
            ->get();

        return view('shop.product', compact('product', 'related'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('active', true)
            ->firstOrFail();

        $products = Product::where('category_id', $category->id)
            ->where('active', true)
            ->with('firstImage')
            ->paginate(12);

        return view('shop.category', compact('category', 'products'));
    }
}