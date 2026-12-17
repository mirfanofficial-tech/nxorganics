@extends('layouts.app')
@section('content')
@php
    $threshold = (float) ($settings['free_shipping_over'] ?? 0);
    $fallback = 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=200&q=60&auto=format&fit=crop';
@endphp
<div class="cx-hero">
    <div class="container">
        <nav class="cx-steps" aria-label="Checkout steps">
            <span class="is-active"><b>1</b> Cart</span><i></i>
            <span><b>2</b> Details</span><i></i>
            <span><b>3</b> Confirmation</span>
        </nav>
        <h1 class="cx-title">Shopping Cart @if(count($items))<small>{{ collect($items)->sum('qty') }} {{ collect($items)->sum('qty') == 1 ? 'item' : 'items' }}</small>@endif</h1>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container">
        @if(count($items))
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-8">
                @if($threshold > 0)
                    @php $after = $subtotal - $price['discount']; $left = max(0, $threshold - $after); $pct = min(100, round($after / $threshold * 100)); @endphp
                    <div class="cx-ship {{ $left <= 0 ? 'is-done' : '' }}">
                        <div class="cx-ship__text">
                            @if($left <= 0)
                                <strong>You've unlocked free shipping!</strong>
                            @else
                                Add <strong>Rs. {{ number_format($left) }}</strong> more to get <strong>free shipping</strong>
                            @endif
                        </div>
                        <div class="cx-ship__bar"><span style="width:{{ $pct }}%"></span></div>
                    </div>
                @endif

                <form action="{{ route('cart.update') }}" method="POST" id="cart-update-form">
                    @csrf
                    <div class="cx-lines">
                    @foreach($items as $item)
                        
                        <article class="cx-line">
                            <a href="{{ $item['url'] }}" class="cx-line__img"><img src="{{ \App\Support\Media::url($item['image'], $fallback) }}" alt="{{ $item['name'] }}"></a>
                            <div class="cx-line__main">
                                <div class="cx-line__cat">{{ $item['category'] }}</div>
                                <a href="{{ $item['url'] }}" class="cx-line__name">{{ $item['name'] }}</a>
                                @if($item['contents'])<div class="cx-line__unit" style="white-space:normal">Includes: {{ $item['contents'] }}</div>@endif
                                <div class="cx-line__unit">Rs. {{ number_format($item['price']) }} each</div>
                                @if($item['max'] !== null && $item['max'] <= 5)<div class="cx-line__warn">Only {{ $item['max'] }} left in stock</div>@endif
                            </div>
                            <div class="cx-qty" data-max="{{ $item['max'] ?? 99 }}">
                                <button type="button" data-step="-1" aria-label="Decrease">&minus;</button>
                                <input type="number" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] }}" min="1" @if($item['max'] !== null) max="{{ $item['max'] }}" @endif aria-label="Quantity">
                                <button type="button" data-step="1" aria-label="Increase">+</button>
                            </div>
                            <div class="cx-line__total">Rs. {{ number_format($item['total']) }}</div>
                            <button type="submit" form="remove-{{ $item['key'] }}" class="cx-line__remove" title="Remove" aria-label="Remove {{ $item['name'] }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6"/></svg>
                            </button>
                        </article>
                    @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-3 mt-3 flex-wrap">
                        <a href="{{ route('shop') }}" class="cx-link">&larr; Continue shopping</a>
                        <button class="btn btn-outline-nx btn-sm" id="cart-update-btn" type="submit">Update cart</button>
                    </div>
                </form>
                @foreach($items as $item)
                    <form id="remove-{{ $item['key'] }}" action="{{ route('cart.remove', $item['key']) }}" method="POST" class="d-none">@csrf</form>
                @endforeach
            </div>
            <div class="col-lg-4">
                <aside class="cx-summary">
                    <h5>Order summary</h5>
                    <div class="cx-row"><span>Subtotal</span><span>Rs. {{ number_format($subtotal) }}</span></div>
                    @if($price['discount'] > 0)<div class="cx-row is-green"><span>Discount ({{ $price['coupon']->code }})</span><span>&minus; Rs. {{ number_format($price['discount']) }}</span></div>@endif
                    <div class="cx-row"><span>Shipping</span><span>{{ $price['shipping'] > 0 ? 'Rs. '.number_format($price['shipping']) : 'Free' }}</span></div>
                    <div class="cx-row cx-row--total"><span>Total</span><span>Rs. {{ number_format($price['total']) }}</span></div>
                    <div class="cx-coupon">@include('storefront.partials.coupon-form')</div>
                    <a href="{{ route('checkout') }}" class="btn btn-nx w-100 btn-lg">Proceed to checkout</a>
                    <ul class="cx-assure">
                        <li>Cash on Delivery available</li>
                        <li>Quick &amp; simple checkout</li>
                        <li>Easy returns</li>
                    </ul>
                </aside>
            </div>
        </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg></div>
                <h3 class="serif" style="color:#002A1C;">Your cart is empty</h3>
                <p class="text-muted mb-4">Looks like you haven't added anything yet. Discover something natural for your routine.</p>
                <a href="{{ route('shop') }}" class="btn btn-nx btn-lg px-4">Start shopping</a>
            </div>
        @endif
    </div>
</div>
<form id="coupon-form" action="{{ route('cart.coupon') }}" method="POST">@csrf</form>
<form id="coupon-remove-form" action="{{ route('cart.coupon.remove') }}" method="POST">@csrf</form>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.cx-qty').forEach(function (box) {
    var input = box.querySelector('input'), max = parseInt(box.dataset.max, 10) || 99, t;
    box.querySelectorAll('button').forEach(function (b) {
        b.addEventListener('click', function () {
            var v = (parseInt(input.value, 10) || 1) + parseInt(b.dataset.step, 10);
            input.value = Math.max(1, Math.min(max, v));
            clearTimeout(t); t = setTimeout(function () { document.getElementById('cart-update-form').submit(); }, 700);
        });
    });
    input.addEventListener('change', function () {
        input.value = Math.max(1, Math.min(max, parseInt(input.value, 10) || 1));
        document.getElementById('cart-update-form').submit();
    });
});
var ub = document.getElementById('cart-update-btn'); if (ub) ub.style.display = 'none';
</script>
@endpush
