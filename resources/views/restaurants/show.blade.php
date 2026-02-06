@extends('layouts.app')

@section('content')

<h1>{{ $restaurant->name }}</h1>

<div class="cards">

@foreach($products as $product)
<div class="card">
    <h4>{{ $product->name }}</h4>
    <strong>{{ $product->price }} грн</strong><br><br>

    <form method="POST" action="/cart/add/{{ $restaurant->id }}/{{ $product->id }}">
        @csrf
        <button class="button">➕ У кошик</button>
    </form>
</div>
@endforeach

</div>

<br>
<a class="button" href="/cart/{{ $restaurant->id }}">🛒 Перейти в кошик</a>

@endsection
