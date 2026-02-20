<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function pay(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'new') {
            return redirect('/')->with('error','Замовлення вже оброблене');
        }

        return view('order.pay', compact('order'));
    }

    public function process(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'new') {
            return redirect('/')->with('error','Замовлення вже оплачене');
        }

        DB::transaction(function () use ($order) {

            // 15% шанс помилки
            if (rand(1,100) <= 15) {

                Payment::create([
                    'order_id' => $order->id,
                    'status'   => 'failed',
                    'amount'   => $order->total_price
                ]);

                throw new \Exception('Payment failed');
            }

            Payment::create([
                'order_id' => $order->id,
                'status'   => 'paid',
                'amount'   => $order->total_price
            ]);

            $order->update([
                'status' => 'paid'
            ]);
        });

        return redirect('/')->with('success','✅ Оплата успішна!');
    }

    private function authorizeOrder(Order $order)
    {
        if ($order->client_id !== Auth::id()) {
            abort(403);
        }
    }
}