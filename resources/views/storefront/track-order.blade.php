@extends('layouts.app')
@section('content')
@php
    $fallback = 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=200&q=60&auto=format&fit=crop';
    $wa = preg_replace('/\D+/', '', (string) ($settings['whatsapp'] ?? ''));
    $stages = [
        'pending'   => ['Order placed',  'We have your order.'],
        'confirmed' => ['Confirmed',     'Our team has confirmed it with you.'],
        'packed'    => ['Packed',        'Your parcel is packed and ready.'],
        'shipped'   => ['Out for delivery', 'It is on its way to you.'],
        'delivered' => ['Delivered',     'Enjoy your products!'],
    ];
    $keys = array_keys($stages);
    $cancelled = $order && $order->status === 'cancelled';
    $current = $order ? max(0, (int) array_search($order->status, $keys, true)) : 0;
    $headline = $order ? [
        'pending'   => ['We\'ve received your order', 'We will contact you shortly to confirm it.'],
        'confirmed' => ['Your order is confirmed', 'We are getting it ready to pack.'],
        'packed'    => ['Your order is packed', 'It will be handed to the courier soon.'],
        'shipped'   => ['Your order is on its way', 'Keep your phone nearby and cash ready for the courier.'],
        'delivered' => ['Your order was delivered', 'Thank you for shopping with us!'],
        'cancelled' => ['This order was cancelled', 'If this is a surprise, please contact us and we will help.'],
    ][$order->status] ?? ['Order status', ''] : null;
@endphp
<div class="cx-hero">
    <div class="container">
        <span class="eyebrow">Order status</span>
        <h1 class="cx-title">Track your order</h1>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <section class="cx-card tk-form">
                    <form action="{{ route('track.order') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label" for="t-num">Order number</label>
                            <input id="t-num" name="order_number" class="form-control" value="{{ request('order_number') }}" placeholder="e.g. NX-ABC12345" required autocomplete="off" style="text-transform:uppercase">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="t-phone">Phone number</label>
                            <input id="t-phone" name="phone" class="form-control" value="{{ request('phone') }}" placeholder="The number you ordered with" required inputmode="tel">
                        </div>
                        <div class="col-md-2"><button class="btn btn-nx w-100">Track</button></div>
                    </form>
                    <p class="tk-hint">You'll find your order number on the confirmation page. Any phone format works (0300…, +92 300…).</p>
                </section>

                @if($searched && !$order)
                    <div class="tk-empty">
                        <div class="tk-empty__icon">?</div>
                        <h4>We couldn't find that order</h4>
                        <p>Please double-check the order number and the phone number you used when ordering.@if($wa) Still stuck? <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">Message us on WhatsApp</a>.@endif</p>
                    </div>
                @endif

                @if($order)
                    <section class="cx-card tk-status {{ $cancelled ? 'is-cancelled' : '' }}">
                        <div class="tk-status__top">
                            <div>
                                <div class="tk-label">Order number</div>
                                <div class="tk-num">{{ $order->order_number }}</div>
                            </div>
                            <span class="tk-pill {{ $cancelled ? 'is-red' : ($order->status === 'delivered' ? 'is-green' : '') }}">{{ ucfirst($order->status) }}</span>
                        </div>
                        <h3 class="tk-headline">{{ $headline[0] }}</h3>
                        <p class="tk-sub">{{ $headline[1] }}</p>

                        @unless($cancelled)
                        <ol class="tk-steps">
                            @foreach($stages as $key => [$label, $hint])
                                @php $i = array_search($key, $keys, true); $state = $i < $current ? 'is-done' : ($i === $current ? 'is-now' : ''); @endphp
                                <li class="{{ $state }}">
                                    <span class="tk-dot">@if($i < $current || ($i === $current && $order->status === 'delivered'))&#10003;@else{{ $i + 1 }}@endif</span>
                                    <strong>{{ $label }}</strong>
                                    <small>{{ $hint }}</small>
                                </li>
                            @endforeach
                        </ol>
                        @endunless
                    </section>

                    <div class="row g-4">
                        <div class="col-md-7">
                            <section class="cx-card h-100">
                                <header class="cx-card__head"><div><h4>Items</h4><p>Placed {{ $order->created_at->format('d M Y, h:i A') }}</p></div></header>
                                <div class="cx-mini cx-mini--flat">
                                    @foreach($order->items as $item)
                                        <div class="cx-mini__row">
                                            <div class="cx-mini__img"><img src="{{ \App\Support\Media::url($item->product?->image ?? $item->bundle?->image, $fallback) }}" alt=""><em>{{ $item->quantity }}</em></div>
                                            <div class="cx-mini__name">{{ $item->product_name }}<small>Rs. {{ number_format($item->price) }} each</small></div>
                                            <div class="cx-mini__total">Rs. {{ number_format($item->total) }}</div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-3">
                                    <div class="cx-row"><span>Subtotal</span><span>Rs. {{ number_format($order->subtotal) }}</span></div>
                                    @if($order->discount > 0)<div class="cx-row is-green"><span>Discount{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</span><span>&minus; Rs. {{ number_format($order->discount) }}</span></div>@endif
                                    <div class="cx-row"><span>Shipping</span><span>{{ $order->shipping_cost > 0 ? 'Rs. '.number_format($order->shipping_cost) : 'Free' }}</span></div>
                                    <div class="cx-row cx-row--total"><span>Total</span><span>Rs. {{ number_format($order->total) }}</span></div>
                                </div>
                            </section>
                        </div>
                        <div class="col-md-5">
                            <section class="cx-card h-100">
                                <header class="cx-card__head"><div><h4>Delivery</h4></div></header>
                                <div class="cx-facts" style="border:0;padding:0;margin:0">
                                    <div class="cx-facts__wide"><small>Deliver to</small><strong>{{ $order->customer_name }}</strong><span>{{ $order->shipping_address }}{{ $order->city ? ', '.$order->city : '' }}</span><span>{{ $order->customer_phone }}</span></div>
                                    <div><small>Payment</small><strong>{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : strtoupper($order->payment_method) }}</strong></div>
                                    <div><small>Payment status</small><strong>{{ ucfirst($order->payment_status) }}</strong></div>
                                </div>
                                <div class="d-grid gap-2 mt-4">
                                    @if($wa)<a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hi, about my order '.$order->order_number) }}" target="_blank" rel="noopener" class="btn btn-outline-nx">Need help? WhatsApp us</a>@endif
                                    <a href="{{ route('shop') }}" class="cx-link text-center">Continue shopping &rarr;</a>
                                </div>
                            </section>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
