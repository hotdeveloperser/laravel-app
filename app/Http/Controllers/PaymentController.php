<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;


class PaymentController extends Controller
{
    public function pay(Order $order)
    {
        // захист від повторної оплати
        if ($order->status !== 'new') {
            return redirect('/')->with('error','Замовлення вже оброблене');
        }

        return view('order.pay', compact('order'));
    }

    public function process(Order $order)
    {
        if ($order->status !== 'new') {
            return redirect('/')->with('error','Замовлення вже оплачене');
        }

        //  15% шанс помилки
        if (rand(1,100) <= 15) {

            Payment::create([
                'order_id' => $order->id,
                'status' => 'failed',
                'amount' => $order->total_price
            ]);

            return back()->with('error','❌ Платіж не пройшов');
        }

        // успішна оплата
        Payment::create([
            'order_id' => $order->id,
            'status' => 'paid',
            'amount' => $order->total_price
        ]);

        $order->status = 'paid';
        $order->save();

        return redirect('/')->with('success','✅ Оплата успішна!');
    }
}
