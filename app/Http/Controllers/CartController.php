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

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.show', [
            'items' => $items,
            'restaurantId' => $restaurantId,
            'total' => $total
        ]);
    }

    public function add($restaurantId, $productId)
    {
        $product = Product::where('id', $productId)
            ->where('restaurant_id', $restaurantId)
            ->firstOrFail();

        $cart = session()->get('cart', []);

        if (!isset($cart[$restaurantId])) {
            $cart[$restaurantId] = [];
        }

        if (isset($cart[$restaurantId][$productId])) {
            $cart[$restaurantId][$productId]['quantity']++;
        } else {
            $cart[$restaurantId][$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Товар додано в кошик');
    }

    
    public function update(Request $request, $restaurantId, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$restaurantId][$productId])) {
            $cart[$restaurantId][$productId]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Кількість оновлено');
    }

    public function decrease($restaurantId, $productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$restaurantId][$productId])) {
            $cart[$restaurantId][$productId]['quantity']--;

            if ($cart[$restaurantId][$productId]['quantity'] <= 0) {
                unset($cart[$restaurantId][$productId]);
            }
        }

        session()->put('cart', $cart);

        return back();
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

    public function clear($restaurantId)
    {
        $cart = session()->get('cart', []);

        unset($cart[$restaurantId]);

        session()->put('cart', $cart);

        return back()->with('success', 'Кошик очищено');
    }
}