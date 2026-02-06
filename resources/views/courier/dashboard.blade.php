@extends('layouts.app')

@section('content')

<h2>🚴 Кабінет курʼєра</h2>

{{-- 🔴 КНОПКА ВИХОДУ --}}
<form method="POST" action="{{ route('logout') }}" style="margin-bottom:20px;">
    @csrf
    <button class="button logout">
        🚪 Вийти з акаунту
    </button>
</form>

{{-- 🟢 ОНЛАЙН / ОФЛАЙН --}}
<form method="POST" action="/courier/{{ $courier->is_online ? 'offline' : 'online' }}">
    @csrf
    <button class="button">
        {{ $courier->is_online ? '🔴 Вийти офлайн' : '🟢 Вийти онлайн' }}
    </button>
</form>

<hr>

<h3>📦 Замовлення</h3>

@foreach($orders as $order)
    <div class="card">
        <p><strong>Замовлення #{{ $order->id }}</strong></p>
        <p>Статус: {{ $order->status }}</p>

        @if($order->status === 'paid')
            <form method="POST" action="/courier/accept/{{ $order->id }}">
                @csrf
                <button class="button">Прийняти</button>
            </form>
        @endif

        @if($order->status === 'in_delivery')
            <form method="POST" action="/courier/complete/{{ $order->id }}">
                @csrf
                <button class="button">Завершити</button>
            </form>
        @endif
    </div>
@endforeach

@endsection
