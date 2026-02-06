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
