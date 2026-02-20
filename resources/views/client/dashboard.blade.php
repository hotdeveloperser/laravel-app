@extends('layouts.app')

@section('content')

@php
    $statuses = [
        'new' => 'Нове',
        'paid' => 'Оплачено',
        'cooking' => 'Готується',
        'in_delivery' => 'В дорозі',
        'done' => 'Доставлено',
        'cancelled' => 'Скасовано',
    ];

    $totalSpent = $orders->sum('total_price');
@endphp

<div class="container">

    <h2 style="margin-bottom:20px;">📊 Кабінет клієнта</h2>

    {{-- ===== СТАТИСТИКА ===== --}}
    <div class="cards" style="margin-bottom:20px;">

        <div class="stat-card">
            <small>Всього замовлень</small>
            <strong>{{ $orders->count() }}</strong>
        </div>

        <div class="stat-card">
            <small>Загальні витрати</small>
            <strong>{{ $totalSpent }} грн</strong>
        </div>

    </div>

    {{-- ===== КНОПКИ ===== --}}
    <div class="card" style="margin-bottom:25px; display:flex; gap:10px; flex-wrap:wrap;">
        <a class="button" href="{{ route('client.profile') }}">👤 Профіль</a>
        <a class="button" href="{{ route('restaurants.index') }}">🍽 Ресторани</a>
        <a class="button" href="{{ route('cart.show', session('current_restaurant')) }}">🛒 Мій кошик</a>
    </div>

    <h3>Мої замовлення</h3>

    @if($orders->isEmpty())

        <div class="card">
            <p>У вас ще немає замовлень 😔</p>
            <a class="button" href="{{ route('restaurants.index') }}">
                Замовити щось смачне 🍕
            </a>
        </div>

    @else

    <div class="cards">

        @foreach($orders as $order)
        <div class="card order-card">

            <div class="admin-header">
                <strong>Замовлення #{{ $order->id }}</strong>

                <span class="badge {{ $order->status }}">
                    {{ $statuses[$order->status] ?? $order->status }}
                </span>
            </div>

            <p>Сума: <b>{{ $order->total_price }} грн</b></p>
            <p>Дата: {{ $order->created_at->format('d.m.Y H:i') }}</p>

            <a href="{{ route('orders.show', $order->id) }}" 
               class="button"
               style="margin-top:10px; display:block; text-align:center;">
                Деталі замовлення
            </a>

        </div>
        @endforeach

    </div>

    <div style="margin-top:20px;">
        {{ $orders->links() }}
    </div>

    @endif

</div>

@endsection
