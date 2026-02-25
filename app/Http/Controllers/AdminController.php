<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            // рахуємо відкриті заявки (у тебе статус open)
            'support_requests' => SupportRequest::where('status', 'open')->count(),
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

    public function requests()
    {
        $requests = SupportRequest::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.requests', compact('requests'));
    }

    // ✅ ПІДТВЕРДИТИ ЗАЯВКУ
    public function approve($id)
    {
        $request = SupportRequest::findOrFail($id);
        $request->status = 'approved';
        $request->save();

        return back()->with('success', 'Заявка підтверджена');
    }

    // ❌ ВІДХИЛИТИ ЗАЯВКУ
    public function reject($id)
    {
        $request = SupportRequest::findOrFail($id);
        $request->status = 'rejected';
        $request->save();

        return back()->with('success', 'Заявка відхилена');
    }
}