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

    <strong>🚀 FastDrop</strong>

    <div class="auth-buttons">

        @auth
            <span>{{ auth()->user()->full_name ?? auth()->user()->email }}</span>

            {{-- Кнопка профілю для клієнта --}}
            @if(auth()->user()->role === 'client')
                <a href="/profile" class="btn">👤 Профіль</a>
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
