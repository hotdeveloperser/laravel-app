@extends('layouts.app')

@section('content')

<h2>🚴 Кабінет курʼєра</h2>

{{-- 🔴 ВИХІД --}}
<form method="POST" action="{{ route('logout') }}" style="margin-bottom:20px;">
    @csrf
    <button class="button logout">
        🚪 Вийти з акаунту
    </button>
</form>

{{-- 🟢 СТАТУС ОНЛАЙН --}}
<form method="POST"
      action="{{ $courier && $courier->is_online ? route('courier.offline') : route('courier.online') }}">
    @csrf
    <button class="button">
        {{ $courier && $courier->is_online ? '🔴 Офлайн' : '🟢 Онлайн' }}
    </button>
</form>

<hr>

{{-- ========================= --}}
{{-- 🆕 НОВІ ЗАМОВЛЕННЯ --}}
{{-- ========================= --}}
<h3>🆕 Нові замовлення</h3>

@forelse($newOrders as $order)
<div class="card">

    <p><strong>Замовлення #{{ $order->id }}</strong></p>

    <p><b>Заклад:</b> {{ $order->restaurant->name ?? '-' }}</p>

    <p><b>Сума:</b> {{ $order->total_price }} грн</p>

    <p><b>Статус:</b> {{ $order->status }}</p>

    {{-- АДРЕСА --}}
    <p>
        <b>Адреса доставки:</b><br>
        @if($order->address)
            {{ $order->address->city }},
            {{ $order->address->street }}
            буд. {{ $order->address->house }}
            @if($order->address->apartment)
                кв. {{ $order->address->apartment }}
            @endif
        @else
            Не вказано
        @endif
    </p>

    {{-- GOOGLE MAPS --}}
    @if($order->address)
        <a target="_blank"
           href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->address->city.' '.$order->address->street.' '.$order->address->house) }}"
           class="button info">
            📍 Відкрити в Google Maps
        </a>
    @endif

    <br><br>

    <form method="POST" action="{{ route('courier.accept', $order) }}">
        @csrf
        <button class="button success">📦 Прийняти</button>
    </form>

</div>
@empty
<p>Немає нових замовлень</p>
@endforelse

<hr>

{{-- ========================= --}}
{{-- 🚚 МОЇ ЗАМОВЛЕННЯ --}}
{{-- ========================= --}}
<h3>🚚 Мої доставки</h3>

@forelse($myOrders as $order)
<div class="card">

    <p><strong>Замовлення #{{ $order->id }}</strong></p>

    <p><b>Заклад:</b> {{ $order->restaurant->name ?? '-' }}</p>

    <p><b>Сума:</b> {{ $order->total_price }} грн</p>

    <p><b>Статус:</b> {{ $order->status }}</p>

    {{-- АДРЕСА --}}
    <p>
        <b>Адреса доставки:</b><br>
        @if($order->address)
            {{ $order->address->city }},
            {{ $order->address->street }}
            буд. {{ $order->address->house }}
            @if($order->address->apartment)
                кв. {{ $order->address->apartment }}
            @endif
        @else
            Не вказано
        @endif
    </p>

    {{-- GOOGLE MAPS --}}
    @if($order->address)
        <a target="_blank"
           href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->address->city.' '.$order->address->street.' '.$order->address->house) }}"
           class="button info">
            📍 Відкрити в Google Maps
        </a>
    @endif

    <br><br>

    <form method="POST" action="{{ route('courier.complete', $order) }}">
        @csrf
        <button class="button danger">✅ Доставлено</button>
    </form>

</div>
@empty
<p>Немає активних доставок</p>
@endforelse

@endsection