@extends('layouts.app')

@section('content')

<h2>🏪 Кабінет закладу</h2>

@if($restaurant->is_open)
<form method="POST" action="/owner/close">
@csrf
<button class="button">🔴 Закрити заклад</button>
</form>
@else
<form method="POST" action="/owner/open">
@csrf
<button class="button">🟢 Відкрити заклад</button>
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

@foreach($products as $product)
<div class="card">
    <strong>{{ $product->name }}</strong>
    <p>{{ $product->price }} грн</p>

    <form method="POST" action="/owner/products/delete/{{ $product->id }}">
        @csrf
        <button class="button">❌ Видалити</button>
    </form>
</div>
@endforeach

<hr>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="button logout">🚪 Вийти з акаунта</button>
</form>

@endsection
