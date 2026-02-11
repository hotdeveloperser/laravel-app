@extends('layouts.app')

@section('content')

<h2>🛠 Центр підтримки</h2>

<form method="POST" action="{{ route('support.store') }}">
    @csrf

    <label>Тип звернення</label><br>

    <select name="type">
        <option value="courier">🚴 Хочу стати курʼєром</option>
        <option value="restaurant">🏪 Хочу додати заклад</option>
        <option value="payment">💳 Проблема з оплатою</option>
        <option value="problem">⚠ Інша проблема</option>
    </select><br><br>

    <input type="text" name="title" placeholder="Коротко" required><br><br>

    <textarea name="message" placeholder="Опишіть ситуацію" required></textarea><br><br>

    <button class="button">Відправити</button>

</form>

@endsection
