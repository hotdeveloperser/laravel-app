@extends('layouts.app')

@section('content')

<h2>🏪 Кабінет закладу</h2>

@if(!$restaurant)

<div class="card">
    <p><b>У вас ще немає підключеного закладу</b></p>
    <p>Відправте заявку через підтримку.</p>

    <a class="button" href="/support">🛠 Подати заявку</a>
</div>

@else

{{-- Статус закладу --}}
@if($restaurant->is_open)
<form method="POST" action="{{ route('owner.close') }}">
    @csrf
    <button class="button warning">🔴 Закрити заклад</button>
</form>

@else
<form method="POST" action="{{ route('owner.open') }}">
    @csrf
    <button class="button success">🟢 Відкрити заклад</button>
</form>
@endif


<hr>

<h3>➕ Додати товар</h3>

<form method="POST" action="/owner/products/store">
@csrf
<input name="name" placeholder="Назва товару" required>
<input name="price" type="number" step="0.01" placeholder="Ціна" required>
<button class="button">Додати</button>
</form>

<hr>

<h3>📋 Мої товари</h3>

@if(isset($products) && $products->count())

<div class="cards">
@foreach($products as $product)
<div class="card">
    <strong>{{ $product->name }}</strong>
    <p>{{ $product->price }} грн</p>

    <form method="POST" action="/owner/products/delete/{{ $product->id }}">
        @csrf
        <button class="button warning">❌ Видалити</button>
    </form>
</div>
@endforeach
</div>

@else
<div class="card">
    Товарів ще немає
</div>
@endif

@endif

<hr>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="button logout">🚪 Вийти з акаунта</button>
</form>

@endsection
