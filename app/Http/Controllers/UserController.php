<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin']);
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.users', compact('users'));
    }

    public function changeRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error','Ви не можете змінити свою роль');
        }

        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() === 1 &&
            $request->role !== 'admin'
        ) {
            return back()->with('error','Не можна понизити останнього адміністратора');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,restaurant,courier,client'
        ]);

        $user->update([
            'role' => $validated['role']
        ]);

        return back()->with('success','Роль успішно оновлена');
    }
}
