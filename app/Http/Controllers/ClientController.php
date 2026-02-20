<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

        public function dashboard()
    {
        $orders = Order::where('client_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10); // краще ніж get()

        return view('client.dashboard', compact('orders'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('client.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Профіль успішно оновлено');
    }
}