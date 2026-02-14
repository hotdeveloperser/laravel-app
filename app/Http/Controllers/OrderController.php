<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /* ============================
       🛒 CHECKOUT
    ============================ */
    public function checkout($restaurantId)
    {
        // 🔒 Тільки авторизовані
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $restaurant = Restaurant::findOrFail($restaurantId);

        // 🔴 Якщо заклад закритий
        if (!$restaurant->is_open) {
            return redirect('/')
                ->with('error', 'Заклад зараз закритий');
        }

        $cart = session()->get('cart', []);
        $items = $cart[$restaurantId] ?? [];

        if (empty($items)) {
            return redirect('/')
                ->with('error', 'Кошик порожній');
        }

        return view('order.checkout', [
            'items' => $items,
            'restaurantId' => $restaurantId
        ]);
    }


    /* ============================
       📦 PLACE ORDER
    ============================ */
    public function place(Request $r, $restaurantId)
    {
        // 🔒 Тільки авторизовані
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $restaurant = Restaurant::findOrFail($restaurantId);

        // 🔴 Якщо заклад закритий
        if (!$restaurant->is_open) {
            return redirect('/')
                ->with('error', 'Заклад зараз закритий');
        }

        $cart = session()->get('cart', []);
        $items = $cart[$restaurantId] ?? [];

        if (empty($items)) {
            return redirect('/')
                ->with('error', 'Кошик порожній');
        }

        /* Розрахунок суми */
        $total = 0;
        foreach ($items as $i) {
            $total += $i['price'] * $i['quantity'];
        }

        /* Адреса */
        $address = Address::create([
            'user_id' => Auth::id(), // 🔥 було 1
            'country' => $r->country,
            'city' => $r->city,
            'street' => $r->street,
            'house' => $r->house
        ]);

        /* Замовлення */
        $order = Order::create([
            'client_id' => Auth::id(), // 🔥 було 1
            'restaurant_id' => $restaurantId,
            'status' => 'new',
            'total_price' => $total,
            'address_id' => $address->id
        ]);

        /* Товари */
        foreach ($items as $pid => $i) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $pid,
                'quantity' => $i['quantity'],
                'price' => $i['price']
            ]);
        }

        /* Очистити кошик */
        unset($cart[$restaurantId]);
        session()->put('cart', $cart);

        return redirect('/order/pay/' . $order->id);
    }
}
