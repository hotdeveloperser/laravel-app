@extends('layouts.app')

@section('content')

<h1>📝 Реєстрація</h1>

<form method="POST" action="/register">
@csrf

<input type="text" name="name" placeholder="Імʼя" required>
<br><br>

<input type="email" name="email" placeholder="Email" required>
<br><br>

<input type="password" name="password" placeholder="Пароль" required>
<br><br>

<button class="button">Зареєструватись</button>
</form>


@endsection
