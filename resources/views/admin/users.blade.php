@extends('layouts.app')

@section('content')

<h1>👥 Всі користувачі</h1>

{{-- 🔍 ПОШУК + ФІЛЬТР --}}
<div class="card" style="margin-bottom:25px;">
    <form method="GET" action="{{ route('admin.users') }}" 
          style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

        <input 
            type="text"
            name="search"
            placeholder="Пошук email або імʼя"
            value="{{ request('search') }}"
        >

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


{{-- 👥 СПИСОК КОРИСТУВАЧІВ --}}
@forelse($users as $user)

<div class="card admin-section">

    {{-- HEADER --}}
    <div class="admin-header">
        <strong>{{ $user->email }}</strong>

        <span class="badge 
            @if($user->role == 'admin') approved
            @elseif($user->role == 'restaurant') open
            @elseif($user->role == 'courier') warning
            @else
            @endif
        ">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    {{-- ACTIONS --}}
    @if(auth()->id() !== $user->id)

        <form method="POST" 
              action="{{ route('admin.users.changeRole', $user->id) }}" 
              class="panel-actions">

            @csrf

            <select name="role">
                @foreach(['client','courier','restaurant','admin'] as $role)
                    <option value="{{ $role }}" 
                        @selected($user->role == $role)>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>

            <button class="button">💾 Змінити</button>

        </form>

    @else
        <p><small>Ви не можете змінити свою роль</small></p>
    @endif

</div>

@empty

<div class="card">
    Користувачів не знайдено
</div>

@endforelse


{{-- 📄 ПАГІНАЦІЯ --}}
<div style="margin-top:25px;">
    {{ $users->withQueryString()->links() }}
</div>

@endsection