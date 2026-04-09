<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('active', true)
            ->orderBy('order')
            ->get();

        $categories = Category::where('active', true)
            ->with(['products' => function ($query) {
                $query->where('active', true)
                      ->with('firstImage')
                      ->take(3);
            }])
            ->get();

        return view('shop.home', compact('banners', 'categories'));
    }
}