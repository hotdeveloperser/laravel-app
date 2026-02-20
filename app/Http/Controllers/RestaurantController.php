<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Order;

class RestaurantController extends Controller
{
    public function __construct()
    {
        // Публічні сторінки доступні всім
        $this->middleware('auth')->except(['index','show']);
    }

    public function index(Request $request)
    {
        $query = Restaurant::where('is_active', 1);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $restaurants = $query->orderBy('name')->paginate(6);

        return view('home', compact('restaurants'));
    }

    public function show($id)
    {
        $restaurant = Restaurant::with(['products' => function($q){
            $q->where('is_available', 1);
        }])->findOrFail($id);

        return view('restaurants.show', compact('restaurant'));
    }


    public function dashboard()
    {
        $restaurant = $this->ownerRestaurant(false);

        if (!$restaurant) {
            return view('owner.dashboard', [
                'restaurant' => null,
                'products' => [],
                'message' => 'Заклад ще не створено'
            ]);
        }

        return view('owner.dashboard', [
            'restaurant' => $restaurant,
            'products' => $restaurant->products
        ]);
    }

    public function open()
    {
        $restaurant = $this->ownerRestaurant();

        $restaurant->update(['is_active' => 1]);

        return back()->with('success','Заклад відкрито');
    }

    public function close()
    {
        $restaurant = $this->ownerRestaurant();

        $restaurant->update(['is_active' => 0]);

        return back()->with('success','Заклад закрито');
    }


    public function products()
    {
        $restaurant = $this->ownerRestaurant();

        return view('owner.products', [
            'restaurant' => $restaurant,
            'products' => $restaurant->products
        ]);
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $restaurant = $this->ownerRestaurant();

        $restaurant->products()->create([
            'name' => $request->name,
            'price' => $request->price,
            'is_available' => 1
        ]);

        return back()->with('success','Товар додано');
    }

    public function deleteProduct($id)
    {
        $restaurant = $this->ownerRestaurant();

        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();

        $product->delete();

        return back()->with('success','Товар видалено');
    }

    public function orders()
    {
        $restaurant = $this->ownerRestaurant();

        $orders = Order::where('restaurant_id', $restaurant->id)
            ->orderByDesc('created_at')
            ->get();

        return view('owner.orders', compact('orders'));
    }

    public function acceptOrder(Order $order)
    {
        $restaurant = $this->ownerRestaurant();

        if ($order->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $order->update([
            'status' => 'cooking'
        ]);

        return back()->with('success','Замовлення прийнято');
    }

       private function ownerRestaurant($fail = true)
    {
        $restaurant = Restaurant::where('user_id', auth()->id())->first();

        if (!$restaurant && $fail) {
            abort(404);
        }

        return $restaurant;
    }
}