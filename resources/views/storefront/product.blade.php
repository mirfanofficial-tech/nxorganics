@php
    $title = ($product->meta_title ?: $product->name).' | '.$settings['site_name'];
    $metaDescription = $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($product->short_description ?: $product->description), 155);
    $images = collect([$product->image])->merge($product->gallery ?? [])->filter()->map(fn ($i) => \App\Support\Media::url($i))->values();
    if ($images->isEmpty()) $images = collect([\App\Support\Media::PLACEHOLDER]);
    $onSale = $product->discount_percent > 0;
    $out = !$product->inStock();
    $low = !$out && $product->track_stock && $product->stock <= 5;
    $reviewCount = $product->approved_reviews_count ?? $product->reviews_count ?? $product->approvedReviews->count();
    $avg = $reviewCount ? round($product->approvedReviews->avg('rating'), 1) : 0;
    $wa = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '');
    $waText = rawurlencode('Hi, I would like to order: '.$product->name.' ('.url()->current().')');
    $benefits = collect($settings['trust_strip'] ?? [])->pluck('text')->filter()->take(3);
@endphp
@extends('layouts.app', ['title' => $title, 'metaDescription' => $metaDescription])

@push('head')
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->meta_title ?: $product->name }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:image" content="{{ $images->first() }}">
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name,
    'image' => $images->all(), 'description' => $metaDescription, 'sku' => $product->sku,
    'brand' => ['@type' => 'Brand', 'name' => $settings['site_name']],
    'offers' => ['@type' => 'Offer', 'priceCurrency' => 'PKR', 'price' => (float) $product->display_price, 'url' => url()->current(),
        'availability' => $out ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock'],
    'aggregateRating' => $reviewCount ? ['@type' => 'AggregateRating', 'ratingValue' => $avg, 'reviewCount' => $reviewCount] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="page-hero page-hero-sm" style="padding:22px 0;">
    <div class="container">
        <nav class="breadcrumb-lite"><a href="{{ route('home') }}">Home</a> <span class="mx-2">/</span> <a href="{{ route('shop') }}">Shop</a>
            @if($product->category)<span class="mx-2">/</span> <a href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>@endif
            <span class="mx-2">/</span> <span style="color:#002A1C;">{{ $product->name }}</span></nav>
    </div>
</div>

<div class="section-pad pt-5 pb-4">
    <div class="container">
        <div class="row g-4 g-xl-5">
            {{-- Gallery --}}
            <div class="col-lg-6">
                <div class="pd-gallery">
                    <div class="pd-main">
                        @if($onSale)<span class="p-badge p-badge-sale pd-badge">-{{ $product->discount_percent }}%</span>@endif
                        <img id="pdMain" src="{{ $images->first() }}" alt="{{ $product->name }}">
                    </div>
                    @if($images->count() > 1)
                    <div class="pd-thumbs">
                        @foreach($images as $i => $img)
                            <button type="button" class="pd-thumb {{ $i === 0 ? 'active' : '' }}" data-src="{{ $img }}" aria-label="Image {{ $i + 1 }}"><img src="{{ $img }}" alt="" loading="lazy"></button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            {{-- Buy box --}}
            <div class="col-lg-6">
                <div class="pd-info">
                    @if($product->category)<a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="eyebrow">{{ $product->category->name }}</a>@endif
                    <h1 class="product-detail-title">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                        @if($reviewCount)
                            <a href="#reviews" class="pd-rating" data-open-tab="reviews-tab"><span class="stars">{{ str_repeat('★', (int) round($avg)) }}{{ str_repeat('☆', 5 - (int) round($avg)) }}</span> <strong>{{ $avg }}</strong> <span class="text-muted">({{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})</span></a>
                        @else
                            <a href="#reviews" class="small text-muted" data-open-tab="reviews-tab">No reviews yet &ndash; be the first</a>
                        @endif
                        @if($product->sku)<span class="small text-muted ms-auto">SKU: {{ $product->sku }}</span>@endif
                    </div>

                    <div class="d-flex align-items-baseline flex-wrap gap-3 mb-3">
                        <span class="price-main">Rs. {{ number_format($product->display_price) }}</span>
                        @if($onSale)
                            <span class="price-old ms-0">Rs. {{ number_format($product->price) }}</span>
                            <span class="save-pill">Save Rs. {{ number_format($product->price - $product->sale_price) }}</span>
                        @endif
                    </div>

                    @if($product->short_description)<p class="pd-short">{{ $product->short_description }}</p>@endif

                    <div class="mb-4">
                        @if($out)<span class="stock-pill stock-out">Out of Stock</span>
                        @elseif($low)<span class="stock-pill stock-low">Only {{ $product->stock }} left &ndash; order soon</span>
                        @else<span class="stock-pill stock-in"><span class="dot"></span>In Stock</span>@endif
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST" id="buy-form" class="pd-buy" data-cart-add>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="qty-stepper" @if($out) hidden @endif>
                            <button type="button" data-step="-1" aria-label="Decrease">&minus;</button>
                            <input type="number" name="qty" value="1" min="1" @if($product->track_stock) max="{{ max(1, (int) $product->stock) }}" @endif aria-label="Quantity">
                            <button type="button" data-step="1" aria-label="Increase">+</button>
                        </div>
                        <button class="btn btn-nx btn-lg flex-grow-1" {{ $out ? 'disabled' : '' }}>{{ $out ? 'Out of Stock' : 'Add to Cart' }}</button>
                    </form>
                    @if($wa)
                        <a href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-outline-nx w-100 mt-3 pd-wa">Order on WhatsApp</a>
                    @endif

                    @if($benefits->count())
                    <ul class="pd-benefits">
                        @foreach($benefits as $b)<li><span class="tb-icon">&#10003;</span>{{ $b }}</li>@endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- Details & reviews --}}
        @php
            $tabs = array_filter([
                'desc' => ['Description', $product->description],
                'ing' => ['Ingredients', $product->ingredients],
                'use' => ['How to Use', $product->how_to_use],
            ], fn ($t) => filled(strip_tags((string) $t[1])));
            $first = array_key_first($tabs) ?? 'reviews';
        @endphp
        <div class="mt-5 detail-tabs" id="reviews">
            <ul class="nav nav-tabs" role="tablist">
                @foreach($tabs as $key => [$label])
                    <li class="nav-item"><button class="nav-link {{ $key === $first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $key }}" type="button">{{ $label }}</button></li>
                @endforeach
                <li class="nav-item"><button class="nav-link {{ $first === 'reviews' ? 'active' : '' }}" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#tab-reviews" type="button">Reviews ({{ $reviewCount }})</button></li>
            </ul>
            <div class="tab-content">
                @foreach($tabs as $key => [$label, $html])
                    <div class="tab-pane fade {{ $key === $first ? 'show active' : '' }}" id="tab-{{ $key }}" style="color:#526057;line-height:1.9;">{!! $html !!}</div>
                @endforeach
                <div class="tab-pane fade {{ $first === 'reviews' ? 'show active' : '' }}" id="tab-reviews">
                    <div class="row g-4 g-lg-5">
                        <div class="col-lg-7">
                            @forelse($product->approvedReviews as $rv)
                                <div class="review-item">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <strong style="color:#002A1C;">{{ $rv->name }}</strong>
                                        <span class="tiny text-muted">{{ $rv->created_at->format('M j, Y') }}</span>
                                    </div>
                                    <div class="stars my-1">{{ str_repeat('★', (int) $rv->rating) }}{{ str_repeat('☆', 5 - (int) $rv->rating) }}</div>
                                    @if($rv->comment)<p class="mb-0" style="color:#526057;">{{ $rv->comment }}</p>@endif
                                </div>
                            @empty
                                <p class="text-muted mb-0">No reviews yet. Share your experience with this product.</p>
                            @endforelse
                        </div>
                        <div class="col-lg-5">
                            <form action="{{ route('product.review', $product->slug) }}" method="POST" class="review-form">
                                @csrf
                                <h5 class="serif mb-3" style="color:#002A1C;">Write a review</h5>
                                <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">
                                <div class="mb-3"><label class="form-label">Your name *</label><input name="name" class="form-control" required maxlength="100" value="{{ old('name') }}"></div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Rating *</label>
                                    <div class="star-input">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio" name="rating" id="st{{ $i }}" value="{{ $i }}" {{ old('rating', 5) == $i ? 'checked' : '' }} required><label for="st{{ $i }}" title="{{ $i }} stars">&#9733;</label>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3"><label class="form-label">Review</label><textarea name="comment" rows="4" class="form-control" maxlength="1500" placeholder="What did you like?">{{ old('comment') }}</textarea></div>
                                <button class="btn btn-nx">Submit review</button>
                                <div class="tiny text-muted mt-2">Reviews appear after approval.</div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($related->count())
        <div class="mt-5 pt-4">
            <div class="section-head reveal">
                <span class="eyebrow">You May Also Like</span>
                <h2 class="section-title mb-0">Related Products</h2>
            </div>
            <div class="row g-4">
                @foreach($related as $p)
                    @include('storefront.partials.product-card', ['product' => $p])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Mobile sticky buy bar --}}
@unless($out)
<div class="pd-sticky d-lg-none">
    <div><div class="tiny text-muted">{{ \Illuminate\Support\Str::limit($product->name, 24) }}</div><strong style="color:#0B8A44;">Rs. {{ number_format($product->display_price) }}</strong></div>
    <button type="submit" form="buy-form" class="btn btn-nx">Add to Cart</button>
</div>
@endunless

<script>
(function(){
  var main=document.getElementById('pdMain');
  document.querySelectorAll('.pd-thumb').forEach(function(t){t.addEventListener('click',function(){
    main.src=t.dataset.src; document.querySelectorAll('.pd-thumb').forEach(function(x){x.classList.remove('active')}); t.classList.add('active');
  });});
  var form=document.getElementById('buy-form'), qty=form.querySelector('input[name=qty]');
  form.querySelectorAll('[data-step]').forEach(function(b){b.addEventListener('click',function(){
    var v=(parseInt(qty.value)||1)+parseInt(b.dataset.step), mn=parseInt(qty.min)||1, mx=qty.max?parseInt(qty.max):99;
    qty.value=Math.min(mx,Math.max(mn,v));
  });});
  document.querySelectorAll('[data-open-tab]').forEach(function(a){a.addEventListener('click',function(){
    var t=document.getElementById(a.dataset.openTab); if(t&&window.bootstrap) bootstrap.Tab.getOrCreateInstance(t).show();
  });});
})();
</script>
@endsection
