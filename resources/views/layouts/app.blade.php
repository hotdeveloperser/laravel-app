<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>FastDrop</title>

<link rel="stylesheet" href="/css/app.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="topbar">

    {{-- ЛОГО (тепер клікабельне) --}}
    <a href="{{ route('home') }}" class="logo">
        🚀 FastDrop
    </a>

    <div class="auth-buttons">

        @auth
    <div class="header-user">

        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="user-info">
            <div class="user-name">
                {{ auth()->user()->name }}
            </div>
            <div class="user-email">
                {{ auth()->user()->email }}
            </div>
        </div>

    </div>

    {{-- Клієнт --}}
    @if(auth()->user()->role === 'client')
        <a href="{{ route('client.profile') }}" class="btn">👤 Профіль</a>
    @endif

    {{-- Курʼєр --}}
    @if(auth()->user()->role === 'courier')
        <a href="/courier" class="btn">🚴 Курʼєрка</a>
    @endif

    {{-- Заклад --}}
    @if(auth()->user()->role === 'restaurant')
        <a href="/owner" class="btn">🏪 Кабінет</a>
    @endif

    {{-- Адмін --}}
    @if(auth()->user()->role === 'admin')
        <a href="/admin" class="btn">🛠 Адмін</a>
    @endif

        @else
            <a href="/login" class="btn login">Вхід</a>
            <a href="/register" class="btn register">Реєстрація</a>
        @endauth

    </div>

</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>
