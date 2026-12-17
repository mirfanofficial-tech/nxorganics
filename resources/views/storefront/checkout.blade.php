@extends('layouts.app')
@section('content')
@php $fallback = 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=200&q=60&auto=format&fit=crop'; @endphp
<div class="cx-hero">
    <div class="container">
        <nav class="cx-steps" aria-label="Checkout steps">
            <a href="{{ route('cart') }}" class="is-done"><b>&#10003;</b> Cart</a><i class="is-done"></i>
            <span class="is-active"><b>2</b> Details</span><i></i>
            <span><b>3</b> Confirmation</span>
        </nav>
        <h1 class="cx-title">Checkout</h1>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container">
        @if($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius:12px">
                <strong>Please fix the following:</strong>
                <ul class="mb-0 mt-1 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form">
            @csrf
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-7">
                    <section class="cx-card">
                        <header class="cx-card__head"><span class="cx-card__num">1</span><div><h4>Contact details</h4><p>We'll call or message you to confirm the order.</p></div></header>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="f-name">Full name *</label>
                                <input id="f-name" name="customer_name" class="form-control" required value="{{ old('customer_name') }}" placeholder="Your full name" autocomplete="name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-phone">Phone number *</label>
                                <input id="f-phone" name="customer_phone" class="form-control" required inputmode="tel" value="{{ old('customer_phone') }}" placeholder="03XX XXXXXXX" autocomplete="tel">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="f-email">Email <span class="text-muted fw-normal">(optional)</span></label>
                                <input id="f-email" name="customer_email" type="email" class="form-control" value="{{ old('customer_email') }}" placeholder="you@example.com" autocomplete="email">
                            </div>
                        </div>
                    </section>
                    <section class="cx-card">
                        <header class="cx-card__head"><span class="cx-card__num">2</span><div><h4>Delivery address</h4><p>Where should we send your order?</p></div></header>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label" for="f-city">City</label>
                                <input id="f-city" name="city" class="form-control" value="{{ old('city') }}" placeholder="Your city" autocomplete="address-level2">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="f-addr">Complete address *</label>
                                <textarea id="f-addr" name="shipping_address" class="form-control" rows="3" required placeholder="House / street, area, nearby landmark" autocomplete="street-address">{{ old('shipping_address') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="f-notes">Order notes <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea id="f-notes" name="notes" class="form-control" rows="2" placeholder="Any delivery instructions…">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </section>
                    <section class="cx-card">
                        <header class="cx-card__head"><span class="cx-card__num">3</span><div><h4>Payment</h4><p>Pay when your order arrives.</p></div></header>
                        <label class="cx-pay is-selected">
                            <input type="radio" checked>
                            <span class="cx-pay__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></span>
                            <span><strong>Cash on Delivery</strong><small>Pay in cash to the courier at your doorstep. No advance payment needed.</small></span>
                        </label>
                    </section>
                </div>
                <div class="col-lg-5">
                    <aside class="cx-summary">
                        <h5>Your order</h5>
                        <div class="cx-mini">
                            @foreach($items as $item)
                                <div class="cx-mini__row">
                                    <div class="cx-mini__img"><img src="{{ \App\Support\Media::url($item['image'], $fallback) }}" alt=""><em>{{ $item['qty'] }}</em></div>
                                    <div class="cx-mini__name">{{ $item['name'] }}<small>Rs. {{ number_format($item['price']) }} each</small></div>
                                    <div class="cx-mini__total">Rs. {{ number_format($item['total']) }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="cx-coupon">@include('storefront.partials.coupon-form')</div>
                        <div class="cx-row"><span>Subtotal</span><span>Rs. {{ number_format($subtotal) }}</span></div>
                        @if($price['discount'] > 0)<div class="cx-row is-green"><span>Discount ({{ $price['coupon']->code }})</span><span>&minus; Rs. {{ number_format($price['discount']) }}</span></div>@endif
                        <div class="cx-row"><span>Shipping</span><span>{{ $price['shipping'] > 0 ? 'Rs. '.number_format($price['shipping']) : 'Free' }}</span></div>
                        <div class="cx-row cx-row--total"><span>Total</span><span>Rs. {{ number_format($price['total']) }}</span></div>
                        <button class="btn btn-nx w-100 btn-lg mt-3" id="place-order">Place order &middot; Rs. {{ number_format($price['total']) }}</button>
                        <p class="cx-fine">By placing your order you agree to our terms and policies.</p>
                        <ul class="cx-assure">
                            <li>Cash on Delivery</li>
                            <li>Delivery across Pakistan</li>
                            <li>Easy returns</li>
                        </ul>
                        <a href="{{ route('cart') }}" class="cx-link d-block text-center mt-2">&larr; Edit cart</a>
                    </aside>
                </div>
            </div>
        </form>
    </div>
</div>
<form id="coupon-form" action="{{ route('cart.coupon') }}" method="POST">@csrf</form>
<form id="coupon-remove-form" action="{{ route('cart.coupon.remove') }}" method="POST">@csrf</form>
@endsection
@push('scripts')
<script>
document.getElementById('checkout-form').addEventListener('submit', function () {
    var b = document.getElementById('place-order'); b.disabled = true; b.textContent = 'Placing your order…';
});
</script>
@endpush
