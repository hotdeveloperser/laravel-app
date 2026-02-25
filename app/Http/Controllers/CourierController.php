<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Courier;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * 🚴 Кабінет курʼєра
     */
    public function dashboard()
    {
        $user = Auth::user();

        $courier = Courier::where('user_id', $user->id)->first();

        // 🆕 Нові замовлення (готові до доставки)
        $newOrders = Order::where('status', 'in_delivery')
            ->whereNull('courier_id')
            ->with(['restaurant','address'])
            ->latest()
            ->get();

        // 🚚 Мої замовлення
        $myOrders = Order::where('courier_id', $user->id)
            ->with(['restaurant','address'])
            ->latest()
            ->get();

        return view('courier.dashboard', compact(
            'courier',
            'newOrders',
            'myOrders'
        ));
    }

    /**
     * 🟢 Онлайн
     */
    public function setOnline()
    {
        $courier = Courier::where('user_id', Auth::id())->first();

        if ($courier) {
            $courier->update(['is_online' => 1]);
        }

        return back();
    }

    /**
     * 🔴 Офлайн
     */
    public function setOffline()
    {
        $courier = Courier::where('user_id', Auth::id())->first();

        if ($courier) {
            $courier->update(['is_online' => 0]);
        }

        return back();
    }

    /**
     * 📦 Прийняти замовлення
     */
    public function acceptOrder(Order $order)
    {
        if ($order->status !== 'in_delivery' || $order->courier_id) {
            return back()->with('error','Замовлення вже недоступне');
        }

        $order->update([
            'courier_id' => Auth::id(),
            'status' => 'delivering'
        ]);

        return back()->with('success','Замовлення прийнято');
    }

    /**
     * ✅ Доставлено
     */
    public function completeOrder(Order $order)
    {
        if ($order->courier_id != Auth::id()) {
            return back()->with('error','Це не ваше замовлення');
        }

        if ($order->status !== 'delivering') {
            return back();
        }

        $order->update([
            'status' => 'done'
        ]);

        return back()->with('success','Замовлення доставлено');
    }
}