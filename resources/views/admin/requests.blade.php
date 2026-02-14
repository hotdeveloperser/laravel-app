@extends('layouts.app')

@section('content')

<h2>📨 Всі заявки</h2>

@foreach($requests as $req)
<div class="card">
    <strong>{{ $req->user->email }}</strong>
    <p>Тип: {{ $req->type }}</p>
    <p>{{ $req->message }}</p>
    <p>Статус: {{ $req->status }}</p>

    @if($req->status == 'pending')
        <form method="POST" action="{{ route('admin.support.approve', $req->id) }}">
            @csrf
            <button class="button success">✅ Підтвердити</button>
        </form>

        <form method="POST" action="{{ route('admin.support.reject', $req->id) }}">
            @csrf
            <button class="button logout">❌ Відхилити</button>
        </form>
    @endif
</div>
@endforeach

@endsection
