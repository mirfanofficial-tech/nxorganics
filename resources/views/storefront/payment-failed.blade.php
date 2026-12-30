@extends('layouts.app')
@section('content')
<div class="cx-hero"><div class="container"><nav class="cx-steps" aria-label="Checkout steps">
    <span class="is-done"><b>&#10003;</b> Cart</span><i class="is-done"></i><span class="is-done"><b>&#10003;</b> Details</span><i class="is-done"></i><span class="is-active"><b>3</b> Payment</span>
</nav></div></div>
<div class="section-pad pt-4"><div class="container" style="max-width:640px">
    <div class="cx-card text-center" style="padding:34px 26px">
        <div style="width:64px;height:64px;border-radius:50%;background:#fdecea;color:#B42318;display:inline-flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 12px">&#10005;</div>
        <h3 class="mb-2">Payment not completed</h3>
        <p class="text-muted mb-1">{{ $message }}</p>
        @if($order)
            <p class="text-muted small">Order <strong>{{ $order->order_number }}</strong> &middot; Rs. {{ number_format($order->total) }} &mdash; your items are being held for you.</p>
            <div class="d-grid gap-2 mt-4">
                @if(\App\Support\Payments\PaymentConfig::isOnline($order->payment_method) && \App\Support\Payments\PaymentConfig::isVerified($order->payment_method))
                    <a href="{{ route('payment.start', $order->order_number) }}" class="btn btn-nx btn-lg">Try {{ \App\Support\Payments\PaymentConfig::label($order->payment_method) }} again</a>
                @endif
                @if(isset($alternatives['cod']))
                    <form method="POST" action="{{ route('payment.cod', $order->order_number) }}">@csrf<button class="btn btn-outline-nx w-100">Pay with Cash on Delivery instead</button></form>
                @endif
                <a href="{{ route('contact') }}" class="cx-link mt-1">Need help? Contact us</a>
            </div>
        @else
            <a href="{{ route('shop') }}" class="btn btn-nx mt-3">Back to shop</a>
        @endif
    </div>
</div></div>
@endsection
