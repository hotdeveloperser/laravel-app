<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout($restaurantId)
{
    $cart = session()->get('cart', []);
    $items = $cart[$restaurantId] ?? [];

    if (empty($items)) {
        return redirect('/')->with('error', 'Кошик порожній');
    }

    return view('order.checkout', [
        'items' => $items,
        'restaurantId' => $restaurantId
    ]);
}


    public function place(Request $r,$restaurant){
        $cart=session()->get('cart',[]);
        $items=$cart[$restaurant] ?? [];

        $total=0;
        foreach($items as $i){
            $total += $i['price']*$i['quantity'];
        }

        $address=Address::create([
            'user_id'=>1,
            'country'=>$r->country,
            'city'=>$r->city,
            'street'=>$r->street,
            'house'=>$r->house
        ]);

        $order=Order::create([
            'client_id'=>1,
            'restaurant_id'=>$restaurant,
            'status'=>'new',
            'total_price'=>$total,
            'address_id'=>$address->id
        ]);

        foreach($items as $pid=>$i){
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$pid,
                'quantity'=>$i['quantity'],
                'price'=>$i['price']
            ]);
        }

        unset($cart[$restaurant]);
        session()->put('cart',$cart);

        return redirect('/order/pay/'.$order->id);
    }
}
