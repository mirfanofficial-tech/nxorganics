@php
    $fallback = 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=200&q=60&auto=format&fit=crop';
    $threshold = (float) ($settings['free_shipping_over'] ?? 0);
    $afterDiscount = $subtotal - $price['discount'];
    $left = max(0, $threshold - $afterDiscount);
    $count = (int) collect($items)->sum('qty');
@endphp
<div class="nx-drawer__scroll">
    @if(count($items))
        @foreach($items as $item)
            <article class="nx-line">
                <a href="{{ $item['url'] }}" class="nx-line__img">
                    <img src="{{ \App\Support\Media::url($item['image'], $fallback) }}" alt="{{ $item['name'] }}" loading="lazy">
                </a>
                <div class="nx-line__main">
                    <div class="nx-line__cat">{{ $item['category'] }}</div>
                    <a href="{{ $item['url'] }}" class="nx-line__name">{{ $item['name'] }}</a>
                    @if($item['contents'])<div class="nx-line__sub">{{ $item['contents'] }}</div>@endif
                    <div class="nx-line__price">Rs. {{ number_format($item['price']) }}</div>
                    @if($item['max'] !== null && $item['max'] <= 5)<div class="nx-line__warn">Only {{ $item['max'] }} left</div>@endif
                    <div class="nx-line__actions">
                        <form action="{{ route('cart.update') }}" method="POST" class="nx-qty" data-cart-drawer-form data-max="{{ $item['max'] ?? 99 }}">
                            @csrf
                            <input type="hidden" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] }}" data-qty-input>
                            <button type="button" data-qty-step="-1" aria-label="Decrease quantity">&minus;</button>
                            <span class="nx-qty__val" data-qty-val>{{ $item['qty'] }}</span>
                            <button type="button" data-qty-step="1" aria-label="Increase quantity">+</button>
                            <noscript><button type="submit" class="nx-qty__update">Update</button></noscript>
                        </form>
                        <form action="{{ route('cart.remove', $item['key']) }}" method="POST" data-cart-drawer-form>
                            @csrf
                            <button type="submit" class="nx-line__remove">Remove</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    @else
        <div class="nx-drawer__empty">
            <div class="nx-drawer__empty-ic">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg>
            </div>
            <h3>Your cart is empty</h3>
            <p>Discover something natural for your routine.</p>
            <a href="{{ route('shop') }}" class="btn btn-nx">Start shopping</a>
        </div>
    @endif
</div>
@if(count($items))
    <div class="nx-drawer__foot">
        @if($threshold > 0)
            <div class="nx-drawer__ship {{ $left <= 0 ? 'is-done' : '' }}">
                @if($left <= 0)
                    You've unlocked <strong>free shipping</strong>!
                @else
                    Add <strong>Rs. {{ number_format($left) }}</strong> more for <strong>free shipping</strong>
                @endif
            </div>
        @endif
        <div class="nx-total"><span>Subtotal ({{ $count }} {{ $count === 1 ? 'item' : 'items' }})</span><span>Rs. {{ number_format($subtotal) }}</span></div>
        @if($price['discount'] > 0)
            <div class="nx-total is-green"><span>Discount ({{ $price['coupon']->code }})</span><span>&minus; Rs. {{ number_format($price['discount']) }}</span></div>
        @endif
        @if($price['shipping'] > 0)
            <div class="nx-total"><span>Shipping</span><span>Rs. {{ number_format($price['shipping']) }}</span></div>
        @endif
        <div class="nx-total nx-total--grand"><span>Total</span><span>Rs. {{ number_format($price['total']) }}</span></div>
        <p class="nx-drawer__note">Taxes and shipping calculated at checkout</p>
        <a href="{{ route('checkout') }}" class="btn btn-nx w-100 nx-drawer__checkout">Checkout <span class="dot">&bull;</span> Rs. {{ number_format($price['total']) }}</a>
        <a href="{{ route('cart') }}" class="nx-drawer__viewcart">View cart</a>
    </div>
@endif
