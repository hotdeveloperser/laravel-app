<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client' // ВСІ СПОЧАТКУ КЛІЄНТИ
        ]);

        Auth::login($user);

        return redirect('/');
    }

    public function loginForm(){
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect('/');
        }

        return back()->with('error','Невірні дані');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
