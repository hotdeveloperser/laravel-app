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
@endphp

<div class="container">

    <h2 style="margin-bottom:20px;">📊 Кабінет клієнта</h2>

    {{-- ===== КНОПКИ ===== --}}
    <div class="card" style="margin-bottom:20px;">
        <a class="button" href="{{ route('client.profile') }}">👤 Профіль</a>
        


    <h3>Мої замовлення</h3>

    @if($orders->isEmpty())
        <div class="card">
            У вас ще немає замовлень
        </div>
    @else

    <div class="cards">
        @foreach($orders as $order)
        <div class="card order-card">

            <strong>Замовлення #{{ $order->id }}</strong>

            <p>
                Статус:
                <span class="status {{ $order->status }}">
                    {{ $statuses[$order->status] ?? $order->status }}
                </span>
            </p>

            <p>Сума: <b>{{ $order->total_price }} грн</b></p>

            <p>Дата: {{ $order->created_at->format('d.m.Y H:i') }}</p>

        </div>
        @endforeach
    </div>

    @endif

</div>

@endsection
