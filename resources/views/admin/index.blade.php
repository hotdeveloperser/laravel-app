@extends('layouts.app')

@section('content')

<h2>🛠 Адмін панель</h2>

<div class="stats">
    <div class="card">👥 Користувачів: {{ $stats['users'] }}</div>
    <div class="card">📨 Нових заявок: {{ $stats['support_requests'] }}</div>
</div>

<div class="card" style="margin-top:20px;">
    <h3>Панелі управління</h3>

    <div class="panel-actions">
        <a href="{{ route('admin.requests') }}" class="button">
            📨 Всі заявки
        </a>

        <a href="{{ route('admin.users') }}" class="button">
            👥 Всі користувачі
        </a>
    </div>
</div>

<form method="POST" action="{{ route('logout') }}" style="margin-top:20px;">
    @csrf
    <button class="button logout">🚪 Вийти</button>
</form>

@endsection
