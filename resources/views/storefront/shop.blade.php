@extends('layouts.app')
@section('content')
@php
    $heroTitle = $currentCategory?->name ?: $settings['shop_title'];
    $heroSub = $currentCategory?->description ?: $settings['shop_subtitle'];
    $heroEyebrow = $currentCategory ? $settings['shop_title'] : $settings['shop_eyebrow'];
@endphp
<div class="page-hero page-hero-sm">
    <div class="container reveal">
        <nav class="breadcrumb-lite mb-2"><a href="{{ route('home') }}">Home</a> <span class="mx-2">/</span> <a href="{{ route('shop') }}">Shop</a>@if($currentCategory) <span class="mx-2">/</span> <span style="color:#002A1C;">{{ $currentCategory->name }}</span>@endif</nav>
        <span class="eyebrow">{{ $heroEyebrow }}</span>
        <h1 class="section-title mb-2">{{ $heroTitle }}</h1>
        <p class="section-sub mb-0" style="margin-left:0;max-width:640px;">{{ $heroSub }}</p>
    </div>
</div>
<div class="section-pad pt-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-3 reveal">
                <div class="filter-card collapse d-lg-block" id="shopFilters">
                    <div class="filter-title">Categories</div>
                    <ul class="filter-list mb-4">
                        <li><a href="{{ route('shop') }}" class="filter-link {{ !request('category') ? 'active' : '' }}"><span>All Products</span><span>&rsaquo;</span></a></li>
                        @foreach($categories as $cat)
                            <li><a href="{{ route('shop',array_merge(request()->except('category','page'),['category'=>$cat->slug])) }}" class="filter-link {{ request('category')==$cat->slug ? 'active' : '' }}"><span>{{ $cat->name }}</span><span>&rsaquo;</span></a></li>
                        @endforeach
                    </ul>
                    <form action="{{ route('shop') }}" id="filter-form">
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                        @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                        <div class="filter-title">Price (Rs.)</div>
                        <div class="d-flex gap-2 mb-3">
                            <input type="number" name="min_price" min="0" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" min="0" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                        <div class="form-check mb-1"><input class="form-check-input" type="checkbox" name="in_stock" value="1" id="f-stock" {{ request()->boolean('in_stock')?'checked':'' }} onchange="this.form.submit()"><label class="form-check-label small" for="f-stock">In stock only</label></div>
                        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="sale" value="1" id="f-sale" {{ request()->boolean('sale')?'checked':'' }} onchange="this.form.submit()"><label class="form-check-label small" for="f-sale">On sale</label></div>
                        <button class="btn btn-nx btn-sm w-100">Apply</button>
                        @if(request()->hasAny(['q','category','min_price','max_price','in_stock','sale','sort']))<a href="{{ route('shop') }}" class="btn btn-link btn-sm w-100 mt-1">Clear all filters</a>@endif
                    </form>
                    <div class="mt-4 p-3 rounded-3" style="background:#FFF9F2;border:1px solid #efe6d8;">
                        <div class="small fw-semibold" style="color:#002A1C;">{{ $settings['shop_help_title'] }}</div>
                        <div class="small text-muted mt-1">{{ $settings['shop_help_text'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="shop-toolbar reveal">
                    <div>
                        @if(request('q'))
                            <div class="small text-muted">Showing results for <strong style="color:#002A1C;">"{{ request('q') }}"</strong> &middot; <strong style="color:#002A1C;">{{ $products->total() }}</strong> found</div>
                        @else
                            <div class="small text-muted">Showing <strong style="color:#002A1C;">{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-nx btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#shopFilters">Filters</button>
                        <select name="sort" form="filter-form" class="form-select form-select-sm toolbar-sort" onchange="document.getElementById('filter-form').submit()" aria-label="Sort products">
                            <option value="">Newest</option>
                            <option value="featured" {{ request('sort')=='featured'?'selected':'' }}>Featured first</option>
                            <option value="price_low" {{ request('sort')=='price_low'?'selected':'' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort')=='price_high'?'selected':'' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort')=='name'?'selected':'' }}>Name (A–Z)</option>
                        </select>
                    </div>
                </div>
                @php
                    $chips = [];
                    if (request('q')) $chips['Search: '.request('q')] = request()->except('q','page');
                    if (request('min_price') !== null && request('min_price') !== '') $chips['From Rs. '.request('min_price')] = request()->except('min_price','page');
                    if (request('max_price') !== null && request('max_price') !== '') $chips['Up to Rs. '.request('max_price')] = request()->except('max_price','page');
                    if (request()->boolean('in_stock')) $chips['In stock'] = request()->except('in_stock','page');
                    if (request()->boolean('sale')) $chips['On sale'] = request()->except('sale','page');
                @endphp
                @if($chips)
                    <div class="filter-chips reveal">
                        @foreach($chips as $label => $params)<a href="{{ route('shop', $params) }}" class="chip">{{ $label }} <span aria-hidden="true">&times;</span></a>@endforeach
                        <a href="{{ route('shop', array_filter(['category' => request('category')])) }}" class="chip chip-clear">Clear all</a>
                    </div>
                @endif
                @if(($bundles ?? collect())->count())
                    <div class="shop-bundles" id="bundles">
                        <div class="shop-bundles__head reveal"><h3>Value Bundles</h3><span>Save more when you buy together</span><a href="{{ route('bundles') }}" class="ms-auto cx-link">See all bundles &rarr;</a></div>
                        <div class="row g-4 mb-5">
                            @foreach($bundles as $bundle)
                                @include('storefront.partials.bundle-card', ['bundle' => $bundle, 'col' => 'col-md-6 col-xl-4'])
                            @endforeach
                        </div>
                        <div class="shop-bundles__head reveal"><h3>All Products</h3></div>
                    </div>
                @endif
                <div class="row g-4">
                    @forelse($products as $product)
                        @include('storefront.partials.product-card', ['product'=>$product])
                    @empty
                        <div class="col-12 reveal"><div class="empty-state"><div class="empty-icon">&#9752;</div><h4 class="serif" style="color:#002A1C;">No products found</h4><p class="text-muted mb-3">{{ $settings['shop_empty_text'] }}</p><a href="{{ route('shop') }}" class="btn btn-nx">View All Products</a></div></div>
                    @endforelse
                </div>
                <div class="mt-5 reveal">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
