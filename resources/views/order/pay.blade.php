@extends('layouts.app')

@section('content')

<h1>💳 Оплата замовлення</h1>

<p>Сума: <b>{{ $order->total_price }} грн</b></p>

@if(session('error'))
    <p class="error">{{ session('error') }}</p>
@endif

<form method="POST" action="/order/pay/{{ $order->id }}" class="payment-box">
    @csrf

    <input type="text" name="card_number" placeholder="Номер картки (4242 4242 4242 4242)" required>
    <input type="text" name="expiry" placeholder="MM/YY (12/26)" required>
    <input type="text" name="cvv" placeholder="CVV (123)" required>

    <button class="button">💰 Оплатити</button>
</form>



@if(session('paid'))
<script>
    const popup = document.getElementById('payment-success');
    popup.style.display = 'block';

    setTimeout(() => popup.style.opacity = '0', 8000);

    setTimeout(() => {
        popup.style.display = 'none';
        window.location.href = '/';
    }, 10000);
</script>
@endif

@endsection
