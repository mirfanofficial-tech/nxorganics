@php
    $onSale = $product->discount_percent > 0;
    $out = !$product->inStock();
    $low = !$out && $product->track_stock && $product->stock <= 5;
@endphp
<div class="col-6 col-lg-3 reveal">
    <div class="product-card">
        <a class="product-media" href="{{ route('product', $product->slug) }}">
            <span class="p-badges">
                @if($onSale)<span class="p-badge p-badge-sale">-{{ $product->discount_percent }}%</span>@endif
                @if($product->is_featured && !$onSale)<span class="p-badge p-badge-best">Best Seller</span>@endif
            </span>
            @if($out)<span class="p-soldout">Sold out</span>@endif
            <img src="{{ \App\Support\Media::url($product->image, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=700&q=80&auto=format&fit=crop') }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="product-body">
            <div class="p-cat">{{ $product->category->name ?? 'Herbal Care' }}</div>
            <a class="p-name" href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
            <div class="p-rating">
                @if(($product->reviews_count ?? 0) > 0)
                    <span class="stars">{{ str_repeat('★', (int) round($product->reviews_avg)) }}{{ str_repeat('☆', 5 - (int) round($product->reviews_avg)) }}</span>
                    <span>{{ number_format($product->reviews_avg, 1) }} ({{ $product->reviews_count }})</span>
                @elseif($low)
                    <span class="p-low">Only {{ $product->stock }} left</span>
                @endif
            </div>
            <div class="p-bottom">
                <div class="p-pricing">
                    <span class="p-price">Rs. {{ number_format($product->display_price) }}</span>
                    @if($onSale)<span class="p-old">Rs. {{ number_format($product->price) }}</span>@endif
                </div>
                <form action="{{ route('cart.add') }}" method="POST" class="mt-3" data-cart-add>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="btn btn-nx btn-sm w-100" {{ $out ? 'disabled' : '' }}>{{ $out ? 'Out of Stock' : 'Add to Cart' }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
