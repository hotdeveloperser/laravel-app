@extends('layouts.app')

@section('content')

<h1>🍽 Заклади</h1>

<div class="cards">
@foreach($restaurants as $restaurant)
<div class="card">
    <h3>{{ $restaurant->name }}</h3>
    <p>{{ $restaurant->description }}</p>
    <small>{{ $restaurant->city }}</small><br><br>

    <a class="button" href="/restaurants/{{ $restaurant->id }}">
        Відкрити меню
    </a>
</div>
@endforeach
</div>

@endsection
