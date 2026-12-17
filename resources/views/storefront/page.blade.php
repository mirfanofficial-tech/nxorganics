@extends('layouts.app')
@section('content')
@php $isAbout = $page->slug === 'about-us'; @endphp
<div class="pg-hero">
    <div class="container reveal">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $page->title }}</span></nav>
        <span class="eyebrow">{{ $isAbout ? 'Our Story' : 'NX Organics' }}</span>
        <h1 class="section-title mb-2">{{ $page->title }}</h1>
        @if($isAbout)<p class="section-sub mb-0" style="margin-left:0">Pure herbal care, made accessible to every home in Pakistan.</p>@endif
    </div>
</div>

@php
    // Policy pages repeat their title as the first heading; the hero already shows it, so drop the duplicate.
    $norm = fn ($t) => strtolower(trim(preg_replace('/\s+/', ' ', str_replace('&', 'and', html_entity_decode(strip_tags($t))))));
    $body = (string) $page->content;
    if (!$isAbout && preg_match('#^\s*<h[1-2][^>]*>(.*?)</h[1-2]>#is', $body, $m) && $norm($m[1]) === $norm($page->title)) {
        $body = preg_replace('#^\s*<h[1-2][^>]*>.*?</h[1-2]>#is', '', $body, 1);
    }
@endphp
<div class="section-pad pt-5">
    <div class="container">
        @if($isAbout)
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal">
                <article class="pg-content">{!! $page->content !!}</article>
            </div>
        </div>
        @else
        <div class="row g-4 g-lg-5">
            <aside class="col-lg-3 order-lg-1 order-2 reveal">
                <div class="pg-side">
                    <div class="pg-side__title">Help &amp; policies</div>
                    <ul>
                        @foreach($supportMenu as $mi)
                            @php $href = \App\Support\Media::link($mi->url); @endphp
                            <li><a href="{{ $href }}" class="{{ url()->current() === $href ? 'active' : '' }}"><span>{{ $mi->title }}</span><i>&rsaquo;</i></a></li>
                        @endforeach
                    </ul>
                    <div class="pg-side__help">
                        <b>Still need help?</b>
                        <span>Our team replies quickly on WhatsApp and phone.</span>
                        <a href="{{ route('contact') }}" class="btn btn-nx btn-sm w-100 mt-2">Contact us</a>
                    </div>
                </div>
            </aside>
            <div class="col-lg-9 order-lg-2 order-1 reveal">
                <article class="pg-content">
                    <div class="pg-meta"><span>Last updated {{ $page->updated_at?->format('d M Y') }}</span></div>
                    {!! $body !!}
                </article>
            </div>
        </div>
        @endif
    </div>
</div>

@if($isAbout)
<section class="pg-stats">
    <div class="container"><div class="row g-4 text-center">
        <div class="col-6 col-md-3"><div class="pg-stat"><b>100%</b><span>Herbal ingredients</span></div></div>
        <div class="col-6 col-md-3"><div class="pg-stat"><b>COD</b><span>Pay on delivery</span></div></div>
        <div class="col-6 col-md-3"><div class="pg-stat"><b>3–7</b><span>Days delivery, nationwide</span></div></div>
        <div class="col-6 col-md-3"><div class="pg-stat"><b>24/7</b><span>WhatsApp support</span></div></div>
    </div></div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="eyebrow">What We Stand For</span>
            <h2 class="section-title">Our Values</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['Purity','Carefully selected herbal ingredients, gentle formulas with no harsh chemicals.','<path d="M12 22V8m0 0C8 8 4 10 2 14c4 2 7 1 10-2m0-4c4 0 8 2 10 6-4 2-7 1-10-2"/>'],
                ['Honesty','Clear product details and fair prices, so you know exactly what you are buying.','<path d="M12 3l7 3v5c0 5-3 7.5-7 9-4-1.5-7-4-7-9V6l7-3z"/><path d="M9 12l2 2 4-5"/>'],
                ['Care','A friendly team that helps with every order, before and after delivery.','<path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 22l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>'],
            ] as [$t,$d,$svg])
            <div class="col-md-4 reveal"><div class="benefit-card"><div class="benefit-icon"><svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $svg !!}</svg></div><h5>{{ $t }}</h5><p>{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="final-cta">
    <div class="container reveal">
        <div class="final-cta-inner">
            <div><h2 class="section-title mb-2" style="font-size:32px">{{ $isAbout ? 'Ready to try herbal care?' : 'Need help with something?' }}</h2><p class="mb-0 text-muted">{{ $isAbout ? 'Browse our range and pay on delivery.' : 'Our team is happy to answer your questions.' }}</p></div>
            <div class="d-flex gap-2 flex-wrap"><a href="{{ route($isAbout ? 'shop' : 'contact') }}" class="btn btn-nx btn-lg px-4">{{ $isAbout ? 'Shop Now' : 'Contact Us' }}</a></div>
        </div>
    </div>
</section>
@endsection
