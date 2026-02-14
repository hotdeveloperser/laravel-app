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

    // Головна сторінка з пошуком і фільтрами
    public function index(Request $request)
    {
        $query = Restaurant::where('is_active', 1);

        // 🔍 Пошук по назві
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 🎯 Фільтр по статусу (відкриті / закриті)
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // 📄 Пагінація
        $restaurants = $query->orderBy('name')->paginate(6);

        return view('home', compact('restaurants'));
    }


    public function show($id)
    {
        $restaurant = Restaurant::findOrFail($id);

        $products = Product::where('restaurant_id', $id)
            ->where('is_available', 1)
            ->get();

        return view('restaurants.show', compact('restaurant', 'products'));
    }


    /* ============================
       🏪 КАБІНЕТ ЗАКЛАДУ
    ============================ */

    public function dashboard()
    {
        $restaurant = Restaurant::where('user_id', auth()->id())->first();

        // Якщо заклад ще не створений
        if (!$restaurant) {
            return view('owner.dashboard', [
                'restaurant' => null,
                'products' => [],
                'message' => 'Заклад ще не створено'
            ]);
        }

        $products = Product::where('restaurant_id', $restaurant->id)->get();

        return view('owner.dashboard', compact('restaurant', 'products'));
    }


    public function open()
{
    $restaurant = Restaurant::where('user_id', auth()->id())->first();

    if ($restaurant) {
        $restaurant->update(['is_active' => 1]);
    }

    return back();
}

public function close()
{
    $restaurant = Restaurant::where('user_id', auth()->id())->first();

    if ($restaurant) {
        $restaurant->update(['is_active' => 0]);
    }

    return back();
}



    /* ============================
       📋 ТОВАРИ
    ============================ */

    public function products()
    {
        $restaurant = Restaurant::where('user_id', auth()->id())->firstOrFail();

        $products = Product::where('restaurant_id', $restaurant->id)->get();

        return view('owner.products', compact('products', 'restaurant'));
    }


    /* ➕ Додати товар */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $restaurant = Restaurant::where('user_id', auth()->id())->firstOrFail();

        Product::create([
            'restaurant_id' => $restaurant->id,
            'name' => $request->name,
            'price' => $request->price,
            'is_available' => 1
        ]);

        return back()->with('success', 'Товар додано');
    }


    /* ❌ Видалити товар */
    public function deleteProduct($id)
    {
        Product::destroy($id);
        return back();
    }


    /* ============================
       📦 ЗАМОВЛЕННЯ
    ============================ */

    public function orders()
    {
        $restaurant = Restaurant::where('user_id', auth()->id())->firstOrFail();

        $orders = Order::where('restaurant_id', $restaurant->id)
            ->orderByDesc('created_at')
            ->get();

        return view('owner.orders', compact('orders'));
    }


    /* ✅ Прийняти замовлення */
    public function acceptOrder(Order $order)
    {
        $order->update([
            'status' => 'cooking'
        ]);

        return back();
    }
}
