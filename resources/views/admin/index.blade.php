@extends('layouts.app')

@section('content')

<h2>🛠 Адмін панель</h2>

<h3>📨 Заявки підтримки</h3>

@foreach($requests as $r)
<div class="card">
    <strong>{{ $r->user->email }}</strong><br>
    Тип: {{ $r->type }}<br>
    {{ $r->message }}<br>
    Статус: {{ $r->status }}

    @if($r->status=='open')
        <form method="POST" action="/admin/support/{{ $r->id }}/approve">
            @csrf
            <button class="button">✅ Підтвердити</button>
        </form>

        <form method="POST" action="/admin/support/{{ $r->id }}/reject">
            @csrf
            <button class="button">❌ Відхилити</button>
        </form>
    @endif
</div>
@endforeach


<hr>

<h3>👥 Користувачі</h3>

@foreach($users as $u)
<div class="card">
    {{ $u->email }} — роль: {{ $u->role }}

    <form method="POST" action="/admin/user/{{ $u->id }}/role">
        @csrf
        <select name="role">
            <option value="client">client</option>
            <option value="courier">courier</option>
            <option value="owner">owner</option>
            <option value="admin">admin</option>
        </select>
        <button class="button">💾 Змінити</button>
    </form>
</div>


@endforeach

<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="button logout">🚪 Вийти з акаунта</button>
</form>

@endsection
