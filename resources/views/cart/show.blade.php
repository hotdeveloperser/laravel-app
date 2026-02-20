@extends('layouts.app')

@section('content')

<h1>🛒 Кошик</h1>

@php $total=0; @endphp

@foreach($items as $item)
<p>
{{ $item['name'] }} — {{ $item['quantity'] }} шт — {{ $item['price']*$item['quantity'] }} грн
</p>
@php $total += $item['price']*$item['quantity']; @endphp
@endforeach

<h3>Разом: {{ $total }} грн</h3>

<a class="button" href="/order/{{ $restaurantId }}/checkout">
Оформити замовлення
</a>

@endsection
@extends('layouts.app')

@section('content')

<h1>🛒 Кошик</h1>

@if(empty($items))

    <div class="card">
        Кошик порожній 😔
    </div>

@else

@php $total = 0; @endphp

@foreach($items as $id => $item)

@php
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
@endphp

<div class="card admin-section">

    <div class="admin-header">
        <strong>{{ $item['name'] }}</strong>
        <span>{{ $subtotal }} грн</span>
    </div>

    {{-- Оновлення кількості --}}
    <form method="POST" action="{{ route('cart.update', $id) }}" class="panel-actions">
        @csrf

        <input type="number"
               name="quantity"
               value="{{ $item['quantity'] }}"
               min="1"
               style="width:80px;">

        <button class="button">Оновити</button>
    </form>

    {{-- Видалення --}}
    <form method="POST" action="{{ route('cart.remove', $id) }}">
        @csrf
        <button class="button logout">❌ Видалити</button>
    </form>

</div>

@endforeach

<div class="card" style="margin-top:20px;">
    <h3>Разом: {{ $total }} грн</h3>

    <a class="button"
       style="width:100%; display:block; text-align:center;"
       href="/order/{{ $restaurantId }}/checkout">
        💳 Оформити замовлення
    </a>
</div>

@endif

@endsection
