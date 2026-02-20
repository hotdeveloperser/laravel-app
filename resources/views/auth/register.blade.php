@extends('layouts.app')

@section('content')

<div class="payment-box">

    <h1 style="text-align:center;">📝 Реєстрація</h1>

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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <input 
            type="text"
            name="name"
            placeholder="Імʼя"
            value="{{ old('name') }}"
            required
        >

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

        <input 
            type="password"
            name="password_confirmation"
            placeholder="Підтвердження пароля"
            required
        >

        <button class="button" style="width:100%;">
            Зареєструватись
        </button>

    </form>

    <p style="text-align:center; margin-top:10px;">
        Вже маєш акаунт?
        <a href="{{ route('login') }}" style="color: var(--primary); font-weight:600;">
            Увійти
        </a>
    </p>

</div>

@endsection
