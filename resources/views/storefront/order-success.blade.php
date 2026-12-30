@extends('layouts.app')
@section('content')
@php
    $fallback = 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=200&q=60&auto=format&fit=crop';
    $wa = preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? ''));
    $waText = rawurlencode('Hi, I placed order '.$order->order_number.'.');
@endphp
<div class="cx-hero">
    <div class="container">
        <nav class="cx-steps" aria-label="Checkout steps">
            <span class="is-done"><b>&#10003;</b> Cart</span><i class="is-done"></i>
            <span class="is-done"><b>&#10003;</b> Details</span><i class="is-done"></i>
            <span class="is-active"><b>&#10003;</b> Confirmation</span>
        </nav>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container">
        <div class="cx-done">
            <div class="cx-done__badge"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
            <span class="eyebrow">Thank you, {{ \Illuminate\Support\Str::of($order->customer_name)->before(' ') }}!</span>
            <h1 class="cx-done__title">Your order is placed</h1>
            <p class="cx-done__sub">We've received your order and will confirm it shortly, usually by phone or WhatsApp. Keep your order number handy.</p>
            <button type="button" class="cx-done__num" id="copy-order" data-num="{{ $order->order_number }}" title="Copy order number">
                <span>Order number</span><strong>{{ $order->order_number }}</strong><em id="copy-hint">Copy</em>
            </button>
        </div>

        <div class="row g-4 g-lg-5 mt-1 align-items-start">
            <div class="col-lg-7">
                <section class="cx-card">
                    <header class="cx-card__head"><div><h4>What you ordered</h4><p>{{ $order->items->sum('quantity') }} {{ $order->items->sum('quantity') == 1 ? 'item' : 'items' }} &middot; placed {{ $order->created_at->format('d M Y, h:i A') }}</p></div></header>
                    <div class="cx-mini cx-mini--flat">
                        @foreach($order->items as $item)
                            <div class="cx-mini__row">
                                <div class="cx-mini__img"><img src="{{ \App\Support\Media::url($item->product?->image ?? $item->bundle?->image, $fallback) }}" alt=""><em>{{ $item->quantity }}</em></div>
                                <div class="cx-mini__name">{{ $item->product_name }}<small>Rs. {{ number_format($item->price) }} each</small></div>
                                <div class="cx-mini__total">Rs. {{ number_format($item->total) }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="cx-card">
                    <header class="cx-card__head"><div><h4>What happens next</h4></div></header>
                    <ol class="cx-next">
                        <li class="is-now"><b>1</b><div><strong>Order received</strong><small>Your order is in our system.</small></div></li>
                        <li><b>2</b><div><strong>We confirm with you</strong><small>Our team will contact you on {{ $order->customer_phone }} to confirm.</small></div></li>
                        <li><b>3</b><div><strong>Packed &amp; shipped</strong><small>Your parcel is packed carefully and handed to the courier.</small></div></li>
                        <li><b>4</b><div><strong>Delivered to your door</strong><small>Pay in cash when it arrives.</small></div></li>
                    </ol>
                </section>
            </div>

            <div class="col-lg-5">
                <aside class="cx-summary">
                    <h5>Order summary</h5>
                    <div class="cx-row"><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal) }}</span></div>
                    @if($order->discount > 0)<div class="cx-row is-green"><span>Discount{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</span><span>&minus; Rs. {{ number_format($order->discount) }}</span></div>@endif
                    <div class="cx-row"><span>Shipping</span><span>{{ $order->shipping_cost > 0 ? 'Rs. '.number_format($order->shipping_cost) : 'Free' }}</span></div>
                    <div class="cx-row cx-row--total"><span>{{ $order->payment_status === 'paid' ? 'Total paid' : 'Total to pay' }}</span><span>Rs. {{ number_format($order->total) }}</span></div>

                    <div class="cx-facts">
                        <div><small>Payment</small><strong>{{ \App\Support\Payments\PaymentConfig::label($order->payment_method) }}</strong>@if($order->payment_method !== 'cod')<span class="cx-pill" style="margin-top:4px">{{ $order->payment_status === 'paid' ? 'Paid' : ($order->payment_method === 'manual' ? 'Awaiting confirmation' : ucfirst($order->payment_status)) }}</span>@endif</div>
                        <div><small>Status</small><strong><span class="cx-pill">{{ ucfirst($order->status) }}</span></strong></div>
                        <div class="cx-facts__wide"><small>Delivering to</small><strong>{{ $order->customer_name }}</strong><span>{{ $order->shipping_address }}{{ $order->city ? ', '.$order->city : '' }}</span><span>{{ $order->customer_phone }}</span></div>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('track.order', ['order_number' => $order->order_number, 'phone' => $order->customer_phone]) }}" class="btn btn-nx btn-lg">Track your order</a>
                        @if($wa)<a href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-outline-nx">Questions? Chat on WhatsApp</a>@endif
                        <a href="{{ route('shop') }}" class="cx-link text-center mt-1">Continue shopping &rarr;</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
(function () {
    var b = document.getElementById('copy-order'); if (!b) return;
    b.addEventListener('click', function () {
        var done = function () { var h = document.getElementById('copy-hint'); h.textContent = 'Copied!'; setTimeout(function () { h.textContent = 'Copy'; }, 1800); };
        if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.num).then(done); else done();
    });
})();
</script>
@endpush
