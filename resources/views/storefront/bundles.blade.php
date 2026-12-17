@extends('layouts.app')
@section('content')
@php $hasFilters = request()->hasAny(['q','category','min_price','max_price','in_stock','sort']); @endphp
<div class="pg-hero">
    <div class="container reveal">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('bundles') }}">Bundles</a>@if($currentCategory)<span>/</span><span>{{ $currentCategory->name }}</span>@endif</nav>
        <span class="eyebrow">Better Together</span>
        <h1 class="section-title mb-2">{{ $currentCategory ? $currentCategory->name.' Bundles' : 'Value Bundles' }}</h1>
        <p class="section-sub mb-0" style="margin-left:0">Hand-picked sets of our herbal products at a special price. Buy together and save.</p>
    </div>
</div>
<div class="section-pad pt-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-3 reveal">
                <div class="filter-card collapse d-lg-block" id="bundleFilters">
                    <div class="filter-title">Categories</div>
                    <ul class="filter-list mb-4">
                        <li><a href="{{ route('bundles', request()->except('category','page')) }}" class="filter-link {{ !request('category') ? 'active' : '' }}"><span>All Bundles</span><span>{{ $all->count() }}</span></a></li>
                        @foreach($categories as $cat)
                            <li><a href="{{ route('bundles', array_merge(request()->except('category','page'), ['category' => $cat->slug])) }}" class="filter-link {{ request('category') == $cat->slug ? 'active' : '' }}"><span>{{ $cat->name }}</span><span>{{ $cat->bundles_count }}</span></a></li>
                        @endforeach
                    </ul>
                    <form action="{{ route('bundles') }}" id="bundle-filter-form">
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                        @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                        <div class="filter-title">Price (Rs.)</div>
                        <div class="d-flex gap-2 mb-2">
                            <input type="number" name="min_price" min="0" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" min="0" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @php $step = max(500, (int) (ceil($priceMax / 3 / 500) * 500)); @endphp
                            @foreach([[0, $step], [$step, $step * 2], [$step * 2, null]] as [$lo, $hi])
                                <a class="chip" href="{{ route('bundles', array_merge(request()->except('min_price','max_price','page'), array_filter(['min_price' => $lo ?: null, 'max_price' => $hi]))) }}">{{ $hi ? ($lo ? number_format($lo).'–'.number_format($hi) : 'Under '.number_format($hi)) : number_format($lo).'+' }}</a>
                            @endforeach
                        </div>
                        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="in_stock" value="1" id="fb-stock" {{ request()->boolean('in_stock') ? 'checked' : '' }} onchange="this.form.submit()"><label class="form-check-label small" for="fb-stock">In stock only</label></div>
                        <button class="btn btn-nx btn-sm w-100">Apply</button>
                        @if($hasFilters)<a href="{{ route('bundles') }}" class="btn btn-link btn-sm w-100 mt-1">Clear all filters</a>@endif
                    </form>
                    <div class="mt-4 p-3 rounded-3" style="background:#FFF9F2;border:1px solid #efe6d8;">
                        <div class="small fw-semibold" style="color:#002A1C;">{{ $settings['shop_help_title'] }}</div>
                        <div class="small text-muted mt-1">{{ $settings['shop_help_text'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="shop-toolbar reveal">
                    <div class="small text-muted">Showing <strong style="color:#002A1C;">{{ $bundles->count() }}</strong> {{ \Illuminate\Support\Str::plural('bundle', $bundles->count()) }}@if(request('q')) for "<strong style="color:#002A1C;">{{ request('q') }}</strong>"@endif</div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-nx btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#bundleFilters">Filters</button>
                        <select name="sort" form="bundle-filter-form" class="form-select form-select-sm toolbar-sort" onchange="document.getElementById('bundle-filter-form').submit()" aria-label="Sort bundles">
                            <option value="">Featured first</option>
                            <option value="price_low" {{ request('sort')=='price_low'?'selected':'' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort')=='price_high'?'selected':'' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort')=='name'?'selected':'' }}>Name (A–Z)</option>
                        </select>
                    </div>
                </div>
                @php
                    $chips = [];
                    if (request('q')) $chips['Search: '.request('q')] = request()->except('q','page');
                    if ($currentCategory) $chips['Category: '.$currentCategory->name] = request()->except('category','page');
                    if (request('min_price') !== null && request('min_price') !== '') $chips['From Rs. '.request('min_price')] = request()->except('min_price','page');
                    if (request('max_price') !== null && request('max_price') !== '') $chips['Up to Rs. '.request('max_price')] = request()->except('max_price','page');
                    if (request()->boolean('in_stock')) $chips['In stock'] = request()->except('in_stock','page');
                @endphp
                @if($chips)
                    <div class="filter-chips reveal">
                        @foreach($chips as $label => $params)<a href="{{ route('bundles', $params) }}" class="chip">{{ $label }} <span aria-hidden="true">&times;</span></a>@endforeach
                        <a href="{{ route('bundles') }}" class="chip chip-clear">Clear all</a>
                    </div>
                @endif
                <div class="row g-4">
                    @forelse($bundles as $bundle)
                        @include('storefront.partials.bundle-card', ['bundle' => $bundle, 'col' => 'col-md-6 col-xl-4'])
                    @empty
                        <div class="col-12 text-center text-muted py-5">No bundles match your filters. <a href="{{ route('bundles') }}">Clear filters</a></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
