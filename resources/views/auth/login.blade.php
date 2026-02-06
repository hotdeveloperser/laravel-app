@extends('layouts.app')

@section('content')

<h1>🔐 Вхід</h1>

@if(session('error'))
<p class="error">{{ session('error') }}</p>
@endif

<form method="POST" action="/login">
@csrf

<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Пароль" required>

<button class="button">Увійти</button>

</form>

@endsection
