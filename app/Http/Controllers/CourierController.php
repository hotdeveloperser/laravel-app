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

        // Отримуємо або створюємо курʼєра
        $courier = Courier::firstOrCreate(
            ['user_id' => auth()->id()],
            ['is_online' => false, 'rating' => 5]
        );

        // 🆕 Нові замовлення (ще ніхто не взяв)
        $newOrders = Order::with('address')
            ->where('status', 'paid')
            ->whereNull('courier_id')
            ->orderByDesc('created_at')
            ->get();

        // 🚚 Мої замовлення
        $myOrders = Order::with('address')
            ->where('courier_id', $courier->id)
            ->where('status', 'in_delivery')
            ->orderByDesc('created_at')
            ->get();

        return view('courier.dashboard', compact(
            'courier',
            'newOrders',
            'myOrders'
        ));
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

        $courier = Courier::where('user_id', auth()->id())->first();

        // ❗ тільки онлайн може брати
        if (!$courier->is_online) {
            return back()->with('error', 'Ви офлайн');
        }

        // ❗ якщо вже взяли або статус не той
        if ($order->status !== 'paid' || $order->courier_id) {
            return back();
        }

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

        $courier = Courier::where('user_id', auth()->id())->first();

        // тільки свої замовлення
        if ($order->courier_id !== $courier->id) {
            abort(403);
        }

        if ($order->status !== 'in_delivery') {
            return back();
        }

        $order->update([
            'status' => 'done'
        ]);

        return back();
    }
}
