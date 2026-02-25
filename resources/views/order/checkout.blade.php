@extends('layouts.app')

@section('content')

<h1>📦 Оформлення</h1>

<form method="POST" action="{{ route('order.place', $restaurant->id) }}">
@csrf

<input name="country" placeholder="Країна" required><br><br>
<input name="city" placeholder="Місто" required><br><br>
<input name="street" placeholder="Вулиця" required><br><br>
<input name="house" placeholder="Будинок" required><br><br>

<button class="button">✅ Підтвердити</button>

</form>

@endsection