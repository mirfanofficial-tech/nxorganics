@extends('layouts.app')
@section('content')
<div class="pg-hero">
    <div class="container reveal">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Bundles</span></nav>
        <span class="eyebrow">Better Together</span>
        <h1 class="section-title mb-2">Value Bundles</h1>
        <p class="section-sub mb-0" style="margin-left:0">Hand-picked sets of our herbal products at a special price. Buy together and save.</p>
    </div>
</div>
<div class="section-pad pt-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 reveal">
            <div class="text-muted">Showing <strong>{{ $bundles->count() }}</strong> {{ $bundles->count() == 1 ? 'bundle' : 'bundles' }}@if(request('q')) for "{{ request('q') }}"@endif</div>
            <form method="GET" action="{{ route('bundles') }}" class="d-flex gap-2">
                @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                <select name="sort" class="form-select" onchange="this.form.submit()" aria-label="Sort bundles">
                    <option value="">Featured</option>
                    <option value="price_low" {{ request('sort')=='price_low'?'selected':'' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort')=='price_high'?'selected':'' }}>Price: High to Low</option>
                </select>
            </form>
        </div>
        <div class="row g-4">
            @forelse($bundles as $bundle)
                @include('storefront.partials.bundle-card', ['bundle' => $bundle, 'col' => 'col-md-6 col-xl-4'])
            @empty
                <div class="col-12 text-center text-muted py-5">No bundles available right now. <a href="{{ route('shop') }}">Browse all products</a></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
