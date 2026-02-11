<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /* ============================
       📊 Кабінет клієнта
    ============================ */
    public function dashboard()
    {
        // ВАЖЛИВО: client_id, а не user_id
        $orders = Order::where('client_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('client.dashboard', compact('orders'));
    }

    /* ============================
       👤 Профіль
    ============================ */
    public function profile()
    {
        return view('client.profile');
    }

    /* ============================
       💾 Оновлення профілю
    ============================ */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = Auth::user();

        $user->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Профіль оновлено');
    }
}
