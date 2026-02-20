@extends('layouts.app')

@section('content')

<h1>📨 Всі заявки</h1>

@if($requests->isEmpty())
    <div class="card">
        <p>Заявок поки що немає.</p>
    </div>
@else

    @foreach($requests as $req)

        <div class="card admin-section">

            {{-- Header --}}
            <div class="admin-header">
                <strong>{{ $req->user->email }}</strong>

                <span class="badge 
                    @if($req->status == 'pending') open
                    @elseif($req->status == 'approved') approved
                    @elseif($req->status == 'rejected') rejected
                    @endif
                ">
                    {{ ucfirst($req->status) }}
                </span>
            </div>

            {{-- Content --}}
            <p><b>Тип:</b> {{ $req->type }}</p>
            <p>{{ $req->message }}</p>

            {{-- Actions --}}
            @if($req->status == 'pending')
                <div class="panel-actions" style="margin-top:15px;">

                    <form method="POST" action="{{ route('admin.support.approve', $req->id) }}">
                        @csrf
                        <button class="button success">✅ Підтвердити</button>
                    </form>

                    <form method="POST" action="{{ route('admin.support.reject', $req->id) }}">
                        @csrf
                        <button class="button logout">❌ Відхилити</button>
                    </form>

                </div>
            @endif

        </div>

    @endforeach

    {{-- Pagination --}}
    <div style="margin-top: 20px;">
        {{ $requests->links() }}
    </div>

@endif

@endsection
