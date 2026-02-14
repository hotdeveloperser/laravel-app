@extends('layouts.app')

@section('content')

<div class="container">

<h2>👥 Всі користувачі</h2>

{{-- ===================== --}}
{{-- 🔍 ПОШУК + ФІЛЬТР --}}
{{-- ===================== --}}
<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.users') }}" 
          style="display:flex; gap:10px; flex-wrap:wrap;">

        {{-- Пошук --}}
        <input 
            type="text"
            name="search"
            placeholder="Пошук email або імʼя"
            value="{{ request('search') }}"
        >

        {{-- Фільтр по ролі --}}
        <select name="role">
            <option value="">Всі ролі</option>

            @foreach(['client','courier','restaurant','admin'] as $role)
                <option value="{{ $role }}" 
                    {{ request('role') == $role ? 'selected' : '' }}>
                    {{ ucfirst($role) }}
                </option>
            @endforeach
        </select>

        <button class="button">🔍 Знайти</button>
    </form>
</div>


{{-- ===================== --}}
{{-- 👥 СПИСОК КОРИСТУВАЧІВ --}}
{{-- ===================== --}}
@forelse($users as $user)
<div class="card">

    <strong>{{ $user->email }}</strong>
    <p>Роль: <b>{{ $user->role }}</b></p>

    <form method="POST" action="{{ route('admin.users.changeRole', $user->id) }}">
        @csrf

        <select name="role">
            @foreach(['client','courier','restaurant','admin'] as $role)
                <option value="{{ $role }}" 
                    @selected($user->role == $role)>
                    {{ $role }}
                </option>
            @endforeach
        </select>

        <button class="button">💾 Змінити</button>
    </form>

</div>
@empty
<div class="card">
    Користувачів не знайдено
</div>
@endforelse


{{-- ===================== --}}
{{-- 📄 ПАГІНАЦІЯ --}}
{{-- ===================== --}}
<div style="margin-top:20px;">
    {{ $users->withQueryString()->links() }}
</div>

</div>

@endsection
