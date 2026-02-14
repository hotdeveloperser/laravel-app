@extends('layouts.app')

@section('content')


{{-- ===================== --}}
{{-- 🔍 ПОШУК І ФІЛЬТР --}}
{{-- ===================== --}}
<form method="GET" action="{{ route('home') }}" class="search-box">
    
    <div class="search-row">
        <input 
            type="text" 
            name="search" 
            placeholder="Пошук закладу..." 
            value="{{ request('search') }}"
            class="search-input"
        >

        <button type="submit" class="search-button">
            🔍
        </button>
    </div>

</form>





<h1>🍽 Заклади</h1>

{{-- ===================== --}}
{{-- 📦 СПИСОК ЗАКЛАДІВ --}}
{{-- ===================== --}}
<div class="cards">

@forelse($restaurants as $restaurant)
<div class="card">
    <h3>{{ $restaurant->name }}</h3>

    <p>{{ $restaurant->description }}</p>
    <small>{{ $restaurant->city }}</small><br>

    <p>
        Статус:
        @if($restaurant->is_open)
            <span class="status done">Відкрито</span>
        @else
            <span class="status paid">Закрито</span>
        @endif
    </p>

    <a class="button" href="/restaurants/{{ $restaurant->id }}">
        Відкрити меню
    </a>
</div>
@empty
<p>Заклади не знайдені</p>
@endforelse

</div>

@endsection
