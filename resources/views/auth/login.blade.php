@extends('layouts.app')

@section('content')

<div class="payment-box">

    <h1 style="text-align:center;">🔐 Вхід</h1>

    {{-- Flash error --}}
    @if(session('error'))
        <div class="card" style="background:#ffe5e5;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="card" style="background:#ffe5e5;">
            <ul style="margin:0; padding-left:15px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input 
            type="email"
            name="email"
            placeholder="Email"
            value="{{ old('email') }}"
            required
        >

        <input 
            type="password"
            name="password"
            placeholder="Пароль"
            required
        >

        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="remember">
            Запамʼятати мене
        </label>

        <button class="button" style="width:100%;">
            Увійти
        </button>

    </form>

</div>

@endsection
