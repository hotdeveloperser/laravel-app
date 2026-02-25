@extends('layouts.app')

@section('content')

<h1>🛠 Адмін панель</h1>

{{-- 🔢 Статистика --}}
<div class="cards" style="margin-bottom: 30px;">

    <div class="stat-card">
        <small>👥 Загальна кількість користувачів</small>
        <strong>{{ $stats['users'] }}</strong>
    </div>

    <div class="stat-card">
        <small>📨 Нові заявки підтримки</small>
        <strong>{{ $stats['support_requests'] }}</strong>
    </div>

</div>

{{-- ⚙ Панель управління --}}
<div class="card">

    <div class="admin-header">
        <h2>Панелі управління</h2>
    </div>

    <div class="panel-actions">

    <div class="actions-left">
        <a href="{{ route('admin.requests') }}" class="button">
            📨 Всі заявки
        </a>

        <a href="{{ route('admin.users') }}" class="button">
            👥 Всі користувачі
        </a>
    </div>

    <div class="actions-right">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="button logout">
                🚪 Вийти
            </button>
        </form>
    </div>

</div>

@endsection
