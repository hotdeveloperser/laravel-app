@extends('layouts.app')

@section('content')

<h2>🛠 Адмін панель</h2>

{{-- ===================== --}}
{{-- 📊 Статистика --}}
{{-- ===================== --}}
<div class="stats">
    <div class="card">👥 Користувачів: {{ $stats['users'] }}</div>
    <div class="card">📨 Нових заявок: {{ $stats['support_requests'] }}</div>
</div>


{{-- ===================== --}}
{{-- 📨 Заявки підтримки --}}
{{-- ===================== --}}
<h3>📨 Заявки підтримки</h3>

@forelse($requests as $r)
<div class="card">

    <strong>{{ $r->user->email }}</strong>
    <div>Тип: <b>{{ $r->type }}</b></div>
    <div>{{ $r->message }}</div>

    <div>
        Статус:
        <span class="status {{ $r->status }}">
            {{ $r->status }}
        </span>
    </div>

    @if($r->status === 'pending')
        <div class="actions">

            <form method="POST" action="{{ route('admin.support.approve',$r) }}">
                @csrf
                <button class="button success">✅ Підтвердити</button>
            </form>

            <form method="POST" action="{{ route('admin.support.reject',$r) }}">
                @csrf
                <button class="button danger">❌ Відхилити</button>
            </form>

        </div>
    @endif

</div>
@empty
<p>Немає заявок</p>
@endforelse


<hr>


{{-- ===================== --}}
{{-- 👥 Користувачі --}}
{{-- ===================== --}}
<h3>👥 Користувачі</h3>

@foreach($users as $u)
<div class="card user-row">

    <div>
        <strong>{{ $u->email }}</strong>
        <span class="role">{{ $u->role }}</span>
    </div>

    <form method="POST" action="{{ route('admin.users.changeRole',$u) }}">
        @csrf

        <select name="role">
            @foreach(['client','courier','restaurant','admin'] as $role)
                <option value="{{ $role }}" @selected($u->role==$role)>
                    {{ $role }}
                </option>
            @endforeach
        </select>

        <button class="button">💾 Змінити</button>
    </form>

</div>
@endforeach


<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="button logout">🚪 Вийти</button>
</form>

@endsection