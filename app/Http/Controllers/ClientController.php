<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:client']);
    }

    /*
    |--------------------------------------------------------------------------
    | 📦 Кабінет клієнта
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $orders = Order::where('client_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('client.dashboard', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | 👤 Профіль
    |--------------------------------------------------------------------------
    */
    public function profile()
    {
        $user = Auth::user();
        return view('client.profile', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | 💾 Оновлення профілю
    |--------------------------------------------------------------------------
    */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Профіль успішно оновлено ✅');
    }

    /*
    |--------------------------------------------------------------------------
    | 🔐 Оновлення пароля
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($request->password);

        $user->save();

        return back()->with('success', 'Пароль успішно оновлено 🔐');
    }
}