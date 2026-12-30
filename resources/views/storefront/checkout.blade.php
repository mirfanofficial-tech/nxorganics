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
                        <header class="cx-card__head"><span class="cx-card__num">3</span><div><h4>Payment</h4><p>{{ count($methods) > 1 ? 'Choose how you would like to pay.' : ($methods ? ($methods[array_key_first($methods)]['description'] ?? '') : '') }}</p></div></header>
                        @php $chosen = old('payment_method'); if (!isset($methods[$chosen])) $chosen = array_key_first($methods); @endphp
                        <div class="cx-paylist">
                        @foreach($methods as $key => $m)
                            <label class="cx-pay {{ $chosen === $key ? 'is-selected' : '' }}" data-pay="{{ $key }}">
                                <input type="radio" name="payment_method" value="{{ $key }}" {{ $chosen === $key ? 'checked' : '' }}>
                                <span class="cx-pay__icon">@include('storefront.partials.payment-badge', ['name' => $m['label'], 'logo' => null, 'as' => ['jazzcash'=>'jazz','easypaisa'=>'easy','card'=>'card','manual'=>'bank','cod'=>'cod'][$key]])</span>
                                <span><strong>{{ $m['label'] }}</strong><small>{{ $m['description'] }}</small>
                                    @if(in_array($key, ['jazzcash', 'easypaisa', 'card']) && \App\Support\Payments\PaymentConfig::mode($key) === 'sandbox')<small style="color:#B42318">Test mode - visible to admins only</small>@endif
                                </span>
                            </label>
                            @if($key === 'manual')
                                <div class="cx-payextra" data-extra="manual" style="{{ $chosen === 'manual' ? '' : 'display:none' }}">
                                    <pre class="cx-acct">{{ $m['account_details'] }}</pre>
                                    @if(filled($m['instructions'] ?? null))<p class="small text-muted mb-2">{{ $m['instructions'] }}</p>@endif
                                    <label class="form-label" for="f-txn">Transaction ID *</label>
                                    <input id="f-txn" name="payment_txn" class="form-control @error('payment_txn') is-invalid @enderror" value="{{ old('payment_txn') }}" maxlength="60" placeholder="e.g. 1234567890">
                                    @error('payment_txn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endif
                        @endforeach
                        </div>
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
                            <li>{{ count($methods) > 1 ? 'Secure payment options' : ($methods['cod'] ?? false ? 'Cash on Delivery' : 'Secure payment') }}</li>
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
// Applying/removing a coupon reloads the page: carry what the customer already typed along with it.
(function () {
    var fields = ['customer_name', 'customer_phone', 'customer_email', 'city', 'shipping_address', 'notes', 'payment_txn'];
    ['coupon-form', 'coupon-remove-form'].forEach(function (id) {
        var f = document.getElementById(id);
        if (!f) return;
        f.addEventListener('submit', function () {
            fields.forEach(function (n) {
                var src = document.querySelector('#checkout-form [name="' + n + '"]');
                if (!src) return;
                var h = f.querySelector('input[type=hidden][data-keep="' + n + '"]');
                if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.name = n; h.setAttribute('data-keep', n); f.appendChild(h); }
                h.value = src.value;
            });
        });
    });
})();
// Payment method choice: highlight the selected card and show the manual-transfer details.
(function () {
    var radios = document.querySelectorAll('#checkout-form input[name="payment_method"]');
    function sync() {
        radios.forEach(function (r) { r.closest('.cx-pay').classList.toggle('is-selected', r.checked); });
        var sel = document.querySelector('#checkout-form input[name="payment_method"]:checked');
        document.querySelectorAll('.cx-payextra').forEach(function (x) { x.style.display = (sel && sel.value === x.getAttribute('data-extra')) ? '' : 'none'; });
        var btn = document.getElementById('place-order');
        if (btn && sel) btn.setAttribute('data-online', ['jazzcash', 'easypaisa', 'card'].indexOf(sel.value) > -1 ? '1' : '0');
    }
    radios.forEach(function (r) { r.addEventListener('change', sync); });
    // keep the choice when the coupon form reloads the page
    ['coupon-form', 'coupon-remove-form'].forEach(function (id) {
        var f = document.getElementById(id); if (!f) return;
        f.addEventListener('submit', function () {
            var sel = document.querySelector('#checkout-form input[name="payment_method"]:checked'); if (!sel) return;
            var h = f.querySelector('input[data-keep="payment_method"]');
            if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.name = 'payment_method'; h.setAttribute('data-keep', 'payment_method'); f.appendChild(h); }
            h.value = sel.value;
        });
    });
    sync();
})();
document.getElementById('checkout-form').addEventListener('submit', function () {
    var b = document.getElementById('place-order'); b.disabled = true; b.textContent = 'Placing your order…';
});
</script>
@endpush
