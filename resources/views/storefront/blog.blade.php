@extends('layouts.app')
@section('content')
@php
    $first = ($posts->currentPage() === 1 && !$q) ? $posts->first() : null;
    $rest = $first ? $posts->slice(1) : $posts;
@endphp
<div class="pg-hero">
    <div class="container reveal">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Blog</span></nav>
        <span class="eyebrow">{{ $settings['blog_eyebrow'] }}</span>
        <h1 class="section-title mb-2">{{ $settings['blog_title'] }}</h1>
        <p class="section-sub mb-4" style="margin-left:0;">{{ $settings['blog_subtitle'] }}</p>
        <form action="{{ route('blog') }}" method="GET" class="blog-search" role="search">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input type="search" name="q" value="{{ $q }}" placeholder="Search articles..." aria-label="Search articles">
            <button class="btn btn-nx btn-sm">Search</button>
        </form>
    </div>
</div>
<div class="section-pad pt-5">
    <div class="container">
        @if($q)<div class="mb-4 small text-muted">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('result', $posts->total()) }} for "<strong style="color:#002A1C">{{ $q }}</strong>" &middot; <a href="{{ route('blog') }}" class="cx-link">Clear search</a></div>@endif

        @if($first)
        <a href="{{ route('blog.show', $first->slug) }}" class="blog-feature reveal text-decoration-none">
            <div class="blog-feature__img"><img src="{{ \App\Support\Media::url($first->image, 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=1200&q=80&auto=format&fit=crop') }}" alt="{{ $first->title }}"><span class="blog-feature__tag">Latest</span></div>
            <div class="blog-feature__body">
                <div class="blog-meta"><span>{{ $first->date }}</span><i></i><span>{{ $first->reading_time }} min read</span></div>
                <h2 class="blog-feature__title">{{ $first->title }}</h2>
                <p class="blog-excerpt">{{ $first->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($first->content), 220) }}</p>
                <span class="btn btn-nx align-self-start">Read article &rarr;</span>
            </div>
        </a>
        @endif

        <div class="row g-4 {{ $first ? 'mt-1' : '' }}">
            @forelse($rest as $post)
                <div class="col-md-6 col-lg-4 reveal">@include('storefront.partials.blog-card', ['post' => $post])</div>
            @empty
                @unless($first)<div class="col-12 text-center text-muted py-5">{{ $q ? 'No articles match your search.' : 'No posts yet. Please check back soon.' }}</div>@endunless
            @endforelse
        </div>
        @if($posts->hasPages())<div class="mt-5 d-flex justify-content-center">{{ $posts->links() }}</div>@endif
    </div>
</div>

<section class="final-cta">
    <div class="container reveal">
        <div class="final-cta-inner">
            <div><h2 class="section-title mb-2" style="font-size:30px">Get new articles in your inbox</h2><p class="mb-0 text-muted">Natural care tips and offers, no spam.</p></div>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="blog-news">@csrf
                <input type="email" name="email" required placeholder="Your email address" aria-label="Email address">
                <button class="btn btn-nx">Subscribe</button>
            </form>
        </div>
    </div>
</section>
@endsection
