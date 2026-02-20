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
}
