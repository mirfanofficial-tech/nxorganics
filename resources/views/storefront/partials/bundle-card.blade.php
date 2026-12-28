@php
    $out = !$bundle->inStock();
    $regular = $bundle->regular_total;
    $max = $bundle->available();
@endphp
<div class="{{ $col ?? 'col-md-6 col-lg-4' }} reveal">
    <article class="bundle-card">
        <div class="bundle-media">
            @if($bundle->discount_percent > 0)<span class="bundle-save">Save {{ $bundle->discount_percent }}%</span>@endif
            @if($out)<span class="p-soldout">Sold out</span>@endif
            @if($bundle->image)
                <img src="{{ \App\Support\Media::url($bundle->image) }}" alt="{{ $bundle->name }}" loading="lazy">
            @else
                <div class="bundle-collage n{{ min(4, $bundle->items->count()) }}">
                    @foreach($bundle->items->take(4) as $bi)
                        <img src="{{ \App\Support\Media::url($bi->product?->image, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=400&q=70&auto=format&fit=crop') }}" alt="">
                    @endforeach
                </div>
            @endif
            <span class="bundle-count">{{ $bundle->items->sum('quantity') }} items</span>
        </div>
        <div class="bundle-body">
            <h3 class="bundle-name">{{ $bundle->name }}</h3>
            @if($bundle->tagline)<p class="bundle-tag">{{ $bundle->tagline }}</p>@endif
            <ul class="bundle-list">
                @foreach($bundle->items as $bi)
                    <li><span>{{ $bi->quantity }}×</span> {{ $bi->product?->name }}</li>
                @endforeach
            </ul>
            <div class="bundle-bottom">
                <div class="p-pricing">
                    <span class="p-price">Rs. {{ number_format($bundle->price) }}</span>
                    @if($bundle->savings > 0)<span class="p-old">Rs. {{ number_format($regular) }}</span>@endif
                </div>
                @if($bundle->savings > 0)<div class="bundle-youSave">You save Rs. {{ number_format($bundle->savings) }}</div>@endif
                <form action="{{ route('cart.add') }}" method="POST" class="mt-3" data-cart-add>
                    @csrf
                    <input type="hidden" name="bundle_id" value="{{ $bundle->id }}">
                    <button class="btn btn-nx w-100" {{ $out ? 'disabled' : '' }}>{{ $out ? 'Out of Stock' : 'Add Bundle to Cart' }}</button>
                </form>
            </div>
        </div>
    </article>
</div>
