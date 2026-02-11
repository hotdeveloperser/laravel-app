<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /* ============================
       📊 DASHBOARD
    ============================ */
    public function dashboard()
    {
        // Статистика
        $stats = [
            'users' => User::count(),
            'support_requests' => SupportRequest::where('status', 'pending')->count(),
        ];

        // Заявки підтримки
        $requests = SupportRequest::with('user')
            ->orderByDesc('created_at')
            ->get();

        // Користувачі
        $users = User::orderByDesc('created_at')->get();

        // ВАЖЛИВО: файл називається index.blade.php
        return view('admin.index', compact('stats', 'requests', 'users'));
    }

    /* ============================
       ✅ APPROVE SUPPORT REQUEST
    ============================ */
    public function approve(SupportRequest $request)
    {
        if ($request->status !== 'pending') {
            return back();
        }

        $request->update([
            'status' => 'approved'
        ]);

        // Зміна ролі користувача
        match ($request->type) {
            'courier'    => $request->user->update(['role' => 'courier']),
            'restaurant' => $request->user->update(['role' => 'restaurant']),
            default      => null,
        };

        return back();
    }

    /* ============================
       ❌ REJECT SUPPORT REQUEST
    ============================ */
    public function reject(SupportRequest $request)
    {
        if ($request->status === 'pending') {
            $request->update([
                'status' => 'rejected'
            ]);
        }

        return back();
    }

    /* ============================
       👤 CHANGE USER ROLE
    ============================ */
    public function changeRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,restaurant,courier,client'
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return back();
    }
}