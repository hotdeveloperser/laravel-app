@extends('layouts.app')

@section('content')

<h2>👤 Мій профіль</h2>

<p><b>Імʼя:</b> {{ auth()->user()->full_name }}</p>
<p><b>Email:</b> {{ auth()->user()->email }}</p>

<hr>

<a class="button" href="/support">🛠 Центр підтримки</a>

<br><br>

<form method="POST" action="/logout">
    @csrf
    <button class="button logout">🚪 Вийти з акаунту</button>
</form>

@endsection
