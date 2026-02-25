@extends('layouts.app')

@section('content')

<div class="container">

<h2 style="margin-bottom:20px;">👤 Мій профіль</h2>

{{-- SUCCESS --}}
@if(session('success'))
    <div class="card" style="background:#e6ffed; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

{{-- ERRORS --}}
@if($errors->any())
    <div class="card" style="background:#ffe5e5; margin-bottom:15px;">
        <ul style="margin:0; padding-left:15px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card" style="margin-bottom:25px;">

    <h3 style="margin-bottom:15px;">Основна інформація</h3>

    <form method="POST" action="{{ route('client.profile.update') }}">
    @csrf

    <div class="form-group">
        <label>Імʼя</label>
        <input type="text" 
               name="name" 
               value="{{ old('name', $user->name) }}" 
               required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" 
               name="email" 
               value="{{ old('email', $user->email) }}" 
               required>
    </div>

    <button type="submit" class="button primary">
        💾 Зберегти зміни
    </button>
</form>

</div>

<div class="card" style="margin-bottom:25px;">

    <h3 style="margin-bottom:15px;">Зміна пароля</h3>

    <form method="POST" action="{{ route('client.password.update') }}">
        @csrf

        <label>Новий пароль</label>
        <input type="password"
               name="password"
               placeholder="Новий пароль">

        <label>Підтвердження пароля</label>
        <input type="password"
               name="password_confirmation"
               placeholder="Повторіть пароль">

        <button type="submit" class="button" style="margin-top:15px;">
            🔐 Оновити пароль
        </button>
    </form>

</div>

<div class="card" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:25px;">
    <a class="button" href="{{ route('client.dashboard') }}">
        📦 Мій кабінет
    </a>

    <a class="button" href="/support">
        🛠 Центр підтримки
    </a>
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="button logout">
        🚪 Вийти
    </button>
</form>

</div>

@endsection
