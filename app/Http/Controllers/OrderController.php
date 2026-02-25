<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* ============================
       🛒 CHECKOUT
    ============================ */
    public function checkout($restaurantId)
    {
        $restaurant = Restaurant::findOrFail($restaurantId);

        // ⚠️ ВАЖНО — используем is_active
        if (!$restaurant->is_active) {
            return back()->with('error', 'Заклад зараз закритий');
        }

        $items = $this->getCartItems($restaurantId);

        if (empty($items)) {
            return back()->with('error', 'Кошик порожній');
        }

        return view('order.checkout', compact('items', 'restaurant'));
    }

    /* ============================
       📦 PLACE ORDER
    ============================ */
    public function place(Request $request, $restaurantId)
    {
        $restaurant = Restaurant::findOrFail($restaurantId);

        if (!$restaurant->is_active) {
            return back()->with('error', 'Заклад зараз закритий');
        }

        $items = $this->getCartItems($restaurantId);

        if (empty($items)) {
            return back()->with('error', 'Кошик порожній');
        }

        $request->validate([
            'country' => 'required|string|max:255',
            'city'    => 'required|string|max:255',
            'street'  => 'required|string|max:255',
            'house'   => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($request, $restaurantId, $items, &$order) {

            $total = collect($items)->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            $address = Address::create([
                'user_id' => Auth::id(),
                'country' => $request->country,
                'city'    => $request->city,
                'street'  => $request->street,
                'house'   => $request->house
            ]);

            $order = Order::create([
                'client_id'     => Auth::id(),
                'restaurant_id' => $restaurantId,
                'status'        => 'new',
                'total_price'   => $total,
                'address_id'    => $address->id
            ]);

            foreach ($items as $productId => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price']
                ]);
            }
        });

        $this->clearCart($restaurantId);

        return redirect()->route('order.payment.pay', $order->id);
    }

    private function getCartItems($restaurantId)
    {
        $cart = session()->get('cart', []);
        return $cart[$restaurantId] ?? [];
    }

    private function clearCart($restaurantId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$restaurantId]);
        session()->put('cart', $cart);
    }
}