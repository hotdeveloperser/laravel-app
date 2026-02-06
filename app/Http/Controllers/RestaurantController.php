<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Order;

class RestaurantController extends Controller
{
    /* ============================
       🌍 ПУБЛІЧНА ЧАСТИНА
    ============================ */

    public function index(){
        $restaurants = Restaurant::where('is_active',1)->get();
        return view('home', compact('restaurants'));
    }

    public function show($id){
        $restaurant = Restaurant::findOrFail($id);

        $products = Product::where('restaurant_id',$id)
                    ->where('is_available',1)
                    ->get();

        return view('restaurants.show', compact('restaurant','products'));
    }


/* ============================
   🏪 КАБІНЕТ ЗАКЛАДУ
============================ */

public function dashboard()
{
    $restaurant = Restaurant::where('owner_id', auth()->id())->first();

    // Якщо заклад ще не створений / не привʼязаний
    if (!$restaurant) {
        return view('owner.dashboard', [
            'restaurant' => null,
            'message' => 'Заклад ще не створено'
        ]);
    }

    return view('owner.dashboard', compact('restaurant'));
}


/* 🟢 Відкрити заклад */
public function open()
{
    $restaurant = Restaurant::where('owner_id', auth()->id())->first();

    if ($restaurant) {
        $restaurant->update(['is_open' => 1]);
    }

    return back();
}


/* 🔴 Закрити заклад */
public function close()
{
    $restaurant = Restaurant::where('owner_id', auth()->id())->first();

    if ($restaurant) {
        $restaurant->update(['is_open' => 0]);
    }

    return back();
}


    /* ============================
       📋 ТОВАРИ
    ============================ */

    public function products(){
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $products = Product::where('restaurant_id', $restaurant->id)->get();

        return view('owner.products', compact('products','restaurant'));
    }


    /* ➕ Додати товар */
    public function storeProduct(Request $r){
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        Product::create([
            'restaurant_id' => $restaurant->id,
            'name' => $r->name,
            'price' => $r->price,
            'is_available' => 1
        ]);

        return back();
    }


    /* ❌ Видалити товар */
    public function deleteProduct($id){
        Product::destroy($id);
        return back();
    }


    /* ============================
       📦 ЗАМОВЛЕННЯ
    ============================ */

    public function orders(){
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $orders = Order::where('restaurant_id', $restaurant->id)
            ->orderByDesc('created_at')
            ->get();

        return view('owner.orders', compact('orders'));
    }


    /* ✅ Прийняти замовлення */
    public function acceptOrder(Order $order){
        $order->update([
            'status' => 'cooking'
        ]);

        return back();
    }
}
