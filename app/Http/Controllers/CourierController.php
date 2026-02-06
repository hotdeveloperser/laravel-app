<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\Order;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    // 🔐 перевірка ролі
    private function checkCourier()
    {
        if (!auth()->check() || auth()->user()->role !== 'courier') {
            abort(403);
        }
    }

    // 📊 Головна панель курʼєра
    public function dashboard()
    {
        $this->checkCourier();

        $courier = Courier::firstOrCreate(
            ['user_id' => auth()->id()],
            ['is_online' => false, 'rating' => 5]
        );

        $orders = Order::with('address')
            ->whereIn('status', ['paid', 'in_delivery'])
            ->orderByDesc('created_at')
            ->get();

        return view('courier.dashboard', compact('orders','courier'));
    }

    // 🟢 Онлайн
    public function setOnline()
    {
        $this->checkCourier();

        Courier::where('user_id', auth()->id())
            ->update(['is_online' => true]);

        return back();
    }

    // 🔴 Офлайн
    public function setOffline()
    {
        $this->checkCourier();

        Courier::where('user_id', auth()->id())
            ->update(['is_online' => false]);

        return back();
    }

    // 📦 Прийняти замовлення
    public function acceptOrder(Order $order)
    {
        $this->checkCourier();

        if ($order->status !== 'paid') return back();

        $courier = Courier::where('user_id', auth()->id())->first();

        $order->update([
            'courier_id' => $courier->id,
            'status' => 'in_delivery'
        ]);

        return back();
    }

    // ✅ Завершити доставку
    public function completeOrder(Order $order)
    {
        $this->checkCourier();

        if ($order->status !== 'in_delivery') return back();

        $order->update(['status' => 'done']);

        return back();
    }
}
