@extends('layouts.app', ['title' => $post->title.' | '.$settings['site_name'], 'metaDescription' => $post->excerpt])
@section('content')
@php $url = url()->current(); $wa = 'https://wa.me/?text='.urlencode($post->title.' '.$url); @endphp
<div class="pg-hero">
    <div class="container reveal" style="max-width:860px;">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('blog') }}">Blog</a><span>/</span><span>Article</span></nav>
        <div class="blog-meta mb-3"><span>{{ $post->date }}</span><i></i><span>{{ $post->reading_time }} min read</span></div>
        <h1 class="section-title mb-0">{{ $post->title }}</h1>
        @if($post->excerpt)<p class="section-sub mt-3 mb-0" style="margin-left:0">{{ $post->excerpt }}</p>@endif
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container" style="max-width:860px;">
        @if($post->image)<img src="{{ \App\Support\Media::url($post->image) }}" alt="{{ $post->title }}" class="post-cover">@endif
        <article class="post-body">{!! $post->content !!}</article>

        <div class="post-share">
            <span>Share this article</span>
            <a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp">WhatsApp</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" target="_blank" rel="noopener" aria-label="Share on Facebook">Facebook</a>
            <button type="button" onclick="navigator.clipboard.writeText('{{ $url }}').then(()=>{this.textContent='Link copied'})">Copy link</button>
        </div>

        <div class="post-cta">
            <div><h4 class="serif mb-1">Try our herbal range</h4><p class="mb-0">Pure, nature-inspired care with Cash on Delivery across Pakistan.</p></div>
            <a href="{{ route('shop') }}" class="btn btn-nx btn-lg">Shop Now</a>
        </div>
        <a href="{{ route('blog') }}" class="cx-link d-inline-block mt-4">&larr; Back to all articles</a>
    </div>
</div>
@if($more->count())
<section class="section-pad bg-cream pt-5">
    <div class="container">
        <div class="section-head text-center"><span class="eyebrow">Keep Reading</span><h2 class="section-title">More to Read</h2></div>
        <div class="row g-4">@foreach($more as $m)<div class="col-md-4 reveal">@include('storefront.partials.blog-card', ['post' => $m])</div>@endforeach</div>
    </div>
</section>
@endif
@if($products->count())
<section class="section-pad">
    <div class="container">
        <div class="section-head text-center"><span class="eyebrow">Shop the Story</span><h2 class="section-title">Popular Products</h2></div>
        <div class="row g-4">@foreach($products as $product)@include('storefront.partials.product-card', ['product' => $product])@endforeach</div>
    </div>
</section>
@endif
@endsection
