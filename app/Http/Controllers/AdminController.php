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
        $stats = [
            'users' => User::count(),
            'support_requests' => SupportRequest::where('status', 'pending')->count(),
        ];

        
        $requests = SupportRequest::with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        
        $users = User::orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.index', compact('stats', 'requests', 'users'));
    }


    /* ============================
       📨 ВСІ ЗАЯВКИ
    ============================ */
    public function requests()
    {
        $requests = SupportRequest::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.requests', compact('requests'));
    }


    /* ============================
       👥 ВСІ КОРИСТУВАЧІ
       + Пошук
       + Фільтр
    ============================ */
    public function users(Request $request)
    {
        $query = User::query();

        
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%$search%")
                  ->orWhere('full_name', 'like', "%$search%");
            });
        }

        
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        
        $users = $query->orderByDesc('created_at')->paginate(10);

        return view('admin.users', compact('users'));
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
