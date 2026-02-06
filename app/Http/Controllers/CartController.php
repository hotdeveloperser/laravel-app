<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show($restaurantId)
    {
        $cart = session()->get('cart', []);
        $items = $cart[$restaurantId] ?? [];

        return view('cart.show', [
            'items' => $items,
            'restaurantId' => $restaurantId
        ]);
    }

    public function add($restaurantId, $productId)
    {
        $cart = session()->get('cart', []);
        $product = Product::findOrFail($productId);

        if (!isset($cart[$restaurantId])) {
            $cart[$restaurantId] = [];
        }

        if (!isset($cart[$restaurantId][$productId])) {
            $cart[$restaurantId][$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1
            ];
        } else {
            $cart[$restaurantId][$productId]['quantity']++;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Товар додано в кошик');
    }

    public function remove($restaurantId, $productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$restaurantId][$productId])) {
            unset($cart[$restaurantId][$productId]);
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Товар видалено');
    }
}
