@extends('layouts.app')

@section('content')

<h1>📦 Оформлення</h1>

<form method="POST" action="/order/{{ $restaurantId }}/place">
@csrf

<input name="country" placeholder="Країна"><br><br>
<input name="city" placeholder="Місто"><br><br>
<input name="street" placeholder="Вулиця"><br><br>
<input name="house" placeholder="Будинок"><br><br>

<button class="button">✅ Підтвердити</button>
</form>

@endsection
