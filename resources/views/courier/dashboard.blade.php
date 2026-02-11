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
<form method="POST" action="{{ $courier->is_online ? route('courier.offline') : route('courier.online') }}">
    @csrf
    <button class="button">
        {{ $courier->is_online ? '🔴 Вийти офлайн' : '🟢 Вийти онлайн' }}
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
    <p>Сума: {{ $order->total_price }} грн</p>
    <p>Статус: {{ $order->status }}</p>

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
    <p>Сума: {{ $order->total_price }} грн</p>
    <p>Статус: {{ $order->status }}</p>

    <form method="POST" action="{{ route('courier.complete', $order) }}">
        @csrf
        <button class="button danger">✅ Доставлено</button>
    </form>
</div>
@empty
<p>Немає активних доставок</p>
@endforelse

@endsection
