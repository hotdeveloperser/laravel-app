@extends('layouts.app')

@section('content')

<h2>👤 Мій профіль</h2>

{{-- повідомлення про успіх --}}
@if(session('success'))
    <div class="alert success">
        {{ session('success') }}
    </div>
@endif

{{-- помилки валідації --}}
@if($errors->any())
    <div class="alert error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form method="POST" action="{{ route('client.profile.update') }}">
        @csrf

        <label>Імʼя</label>
        <input type="text"
               name="full_name"
               value="{{ old('full_name', auth()->user()->full_name ?? '') }}"
               required>

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email', auth()->user()->email ?? '') }}"
               required>

        <br><br>

        <button type="submit" class="button">💾 Зберегти</button>
    </form>
</div>

<hr>

<div class="card">
    <a class="button" href="{{ route('client.dashboard') }}">
        📦 Мій кабінет
    </a>

    <a class="button" href="/support">
        🛠 Центр підтримки
    </a>
</div>

<br>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="button logout">🚪 Вийти</button>
</form>

@endsection