<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // ─── Exibir carrinho ──────────────────────────────────────────────────────
    public function index()
    {
        $cart       = session('cart', []);
        $cartItems  = $this->buildCartItems($cart);
        $errors     = $this->validateCart($cartItems);
        $subtotal   = collect($cartItems)->sum('subtotal');

        return view('shop.cart', compact('cartItems', 'errors', 'subtotal'));
    }

    // ─── Adicionar ao carrinho ────────────────────────────────────────────────
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::with('category')->findOrFail($request->product_id);

        if (!$product->active) {
            return back()->with('error', 'Este produto não está disponível.');
        }

        if (!$product->infinite_stock && $product->stock < $request->quantity) {
            return back()->with('error', 'Quantidade solicitada indisponível em estoque.');
        }

        if ($request->quantity < $product->min_qty) {
            return back()->with('error', "A quantidade mínima para este produto é {$product->min_qty} unidades.");
        }

        $cart = session('cart', []);
        $key  = (string) $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'name'         => $product->name,
                'slug'         => $product->slug,
                'price'        => (float) $product->price,
                'min_qty'      => $product->min_qty,
                'category_id'  => $product->category_id,
                'category_name'=> $product->category->name,
                'min_qty_mix'  => $product->category->min_qty_mix,
                'image'        => $product->firstImage?->path,
                'quantity'     => $request->quantity,
                'infinite_stock' => $product->infinite_stock,
                'stock'        => $product->stock,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')
            ->with('success', "\"{$product->name}\" adicionado ao carrinho!");
    }

    // ─── Atualizar quantidade ─────────────────────────────────────────────────
    public function update(Request $request, string $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);

        if (!isset($cart[$productId])) {
            return back()->with('error', 'Item não encontrado no carrinho.');
        }

        $item = $cart[$productId];

        if ($request->quantity < $item['min_qty']) {
            return back()->with('error', "A quantidade mínima para este produto é {$item['min_qty']} unidades.");
        }

        if (!$item['infinite_stock'] && $request->quantity > $item['stock']) {
            return back()->with('error', 'Quantidade solicitada indisponível em estoque.');
        }

        $cart[$productId]['quantity'] = $request->quantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Quantidade atualizada!');
    }

    // ─── Remover item ─────────────────────────────────────────────────────────
    public function remove(string $productId)
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removido do carrinho.');
    }

    // ─── Limpar carrinho ──────────────────────────────────────────────────────
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Carrinho esvaziado.');
    }

    // ─── Helper: montar itens com subtotal ────────────────────────────────────
    public function buildCartItems(array $cart): array
    {
        $items = [];
        foreach ($cart as $key => $item) {
            $items[$key] = array_merge($item, [
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }
        return $items;
    }

    // ─── Helper: validar regras de quantidade ────────────────────────────────
    public function validateCart(array $cartItems): array
    {
        $errors = [];

        // Regra 1: Quantidade mínima por produto individual
        foreach ($cartItems as $key => $item) {
            if ($item['quantity'] < $item['min_qty']) {
                $errors[] = "\"{$item['name']}\" requer no mínimo {$item['min_qty']} unidades (você tem {$item['quantity']}).";
            }
        }

        // Regra 2: Quantidade mínima por mix de categoria
        $byCategory = [];
        foreach ($cartItems as $item) {
            $catId = $item['category_id'];
            if (!isset($byCategory[$catId])) {
                $byCategory[$catId] = [
                    'name'        => $item['category_name'],
                    'min_qty_mix' => $item['min_qty_mix'],
                    'total_qty'   => 0,
                ];
            }
            $byCategory[$catId]['total_qty'] += $item['quantity'];
        }

        foreach ($byCategory as $catData) {
            if ($catData['min_qty_mix'] > 0 && $catData['total_qty'] < $catData['min_qty_mix']) {
                $errors[] = "Categoria \"{$catData['name']}\" requer no mínimo {$catData['min_qty_mix']} unidades no total (você tem {$catData['total_qty']}).";
            }
        }

        return $errors;
    }
}