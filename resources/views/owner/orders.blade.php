@extends('layouts.app')

@section('content')

<h2>📦 Замовлення закладу</h2>

@forelse($orders as $order)

<div class="order-card">

    <h3>Замовлення №{{ $order->id }}</h3>

    <p><b>Клієнт:</b> {{ $order->client->name ?? '—' }}</p>
    <p><b>Адреса:</b> {{ $order->address->street ?? '—' }}</p>

    <p>
        <b>Статус:</b>
        <span class="order-status status-{{ $order->status }}">
            {{ strtoupper($order->status) }}
        </span>
    </p>

    <h4>🍽 Склад замовлення:</h4>

    <table class="order-table">
        <tr>
            <th>Товар</th>
            <th>Кількість</th>
            <th>Ціна</th>
        </tr>

        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product->name ?? 'Товар видалено' }}</td>
            <td align="center">{{ $item->quantity }}</td>
            <td align="center">{{ $item->price }} грн</td>
        </tr>
        @endforeach
    </table>

    <p><b>Загальна сума: {{ $order->total_price }} грн</b></p>

    {{-- Кнопки статусів --}}

    @if($order->status == 'new')
        <form method="POST" action="{{ route('owner.orders.accept', $order) }}">
            @csrf
            <button class="btn btn-primary">Прийняти</button>
        </form>
    @endif

    @if($order->status == 'cooking')
        <form method="POST" action="{{ route('owner.orders.ready', $order) }}">
            @csrf
            <button class="btn btn-success">Готово</button>
        </form>
    @endif

    @if(!in_array($order->status, ['done','cancelled']))
        <form method="POST" action="{{ route('owner.orders.cancel', $order) }}">
            @csrf
            <button class="btn btn-danger">Скасувати</button>
        </form>
    @endif

</div>

@empty
<p>Замовлень поки немає.</p>
@endforelse

@endsection