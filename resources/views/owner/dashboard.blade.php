@extends('layouts.app')

@section('content')

<h2>🏪 Кабінет закладу</h2>

{{-- Повідомлення --}}
@if(session('success'))
    <div class="card" style="background:#e6ffe6; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

@if(!$restaurant)

<div class="card">
    <p><b>У вас ще немає підключеного закладу</b></p>
    <p>Відправте заявку через підтримку.</p>

    <a class="button" href="/support">🛠 Подати заявку</a>
</div>

@else

{{-- Статус закладу --}}
<div class="owner-actions">

    @if($restaurant->is_active)
        <form method="POST" action="{{ route('owner.close') }}">
            @csrf
            <button class="button warning">
                🔴 Закрити заклад
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('owner.open') }}">
            @csrf
            <button class="button success">
                🟢 Відкрити заклад
            </button>
        </form>
    @endif

    <a href="{{ route('owner.orders') }}" class="button info">
        📦 Переглянути замовлення
    </a>

</div>
<hr>

<h3>➕ Додати товар</h3>

<form method="POST" action="{{ route('owner.products.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Назва товару" required>
    <input type="number" name="price" step="0.01" placeholder="Ціна" required>

    <button type="submit" class="button">Додати</button>
</form>

<hr>

<h3>📋 Мої товари</h3>

@if($products && $products->count())

<div class="cards">
@foreach($products as $product)
<div class="card">
    <strong>{{ $product->name }}</strong>
    <p>{{ $product->price }} грн</p>

    <form method="POST" action="{{ route('owner.products.delete', $product->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="button warning">
            ❌ Видалити
        </button>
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
    <button type="submit" class="button logout">
        🚪 Вийти з акаунта
    </button>
</form>

@endsection