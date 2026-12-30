@extends('layouts.app')

@section('content')
{{-- Hero (HomeSlider rows when active, otherwise the Hero settings) --}}
@php $on = fn (string $k) => ($settings['show_'.$k] ?? 'yes') !== 'no'; @endphp
@php
$slides = $sliders->count()
    ? $sliders->map(fn($sl) => [
        'title' => $sl->title ?: $settings['hero_title'], 'accent' => '', 'subtitle' => $sl->subtitle ?: $settings['hero_subtitle'],
        'image' => \App\Support\Media::url($sl->image, \App\Support\Media::url($settings['hero_image'])), 'btn' => $sl->button_text ?: $settings['hero_primary_text'],
        'link' => \App\Support\Media::link($sl->button_link ?: $settings['hero_primary_link']),
    ])->all()
    : [[
        'title' => $settings['hero_title'], 'accent' => $settings['hero_title_accent'], 'subtitle' => $settings['hero_subtitle'],
        'image' => \App\Support\Media::url($settings['hero_image']), 'btn' => $settings['hero_primary_text'], 'link' => \App\Support\Media::link($settings['hero_primary_link']),
    ]];
@endphp
@if($on('hero'))
<section class="hero position-relative overflow-hidden">
    <div class="hero-leaf hero-leaf-1"></div>
    <div class="hero-leaf hero-leaf-2"></div>
    <div id="heroCarousel" class="carousel slide carousel-fade" @if(count($slides) > 1) data-bs-ride="carousel" data-bs-interval="6000" @endif>
        <div class="carousel-inner">
        @foreach($slides as $i => $sl)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    @if($settings['hero_eyebrow'])<span class="eyebrow">{{ $settings['hero_eyebrow'] }}</span>@endif
                    <h1 class="hero-title">{{ $sl['title'] }} @if($sl['accent'])<span class="text-accent-serif">{{ $sl['accent'] }}</span>@endif</h1>
                    <p class="hero-text">{{ $sl['subtitle'] }}</p>
                    <div class="d-flex gap-3 flex-wrap mt-4">
                        @if($sl['btn'])<a href="{{ $sl['link'] }}" class="btn btn-nx btn-lg px-4">{{ $sl['btn'] }}</a>@endif
                        @if($settings['hero_secondary_text'])<a href="{{ \App\Support\Media::link($settings['hero_secondary_link']) }}" class="btn btn-outline-nx btn-lg px-4">{{ $settings['hero_secondary_text'] }}</a>@endif
                    </div>
                    @if(!empty($settings['hero_trust']))
                    <div class="hero-trust mt-4">
                        @foreach($settings['hero_trust'] as $t)<div class="hero-trust-item"><span class="trust-dot"></span>{{ $t['text'] ?? '' }}</div>@endforeach
                    </div>
                    @endif
                    @if(!empty($settings['hero_stats']))
                    <div class="hero-stats mt-4">
                        @foreach($settings['hero_stats'] as $st)<div class="hero-stat"><strong>{{ $st['value'] ?? '' }}</strong><span>{{ $st['label'] ?? '' }}</span></div>@endforeach
                    </div>
                    @endif
                </div>
                <div class="col-lg-6 reveal-delay-2">
                    <div class="hero-visual">
                        <div class="hero-circle"></div>
                        <img class="hero-main-img" src="{{ $sl['image'] }}" alt="{{ $sl['title'] }}" @if($i > 0) loading="lazy" @endif>
                        <div class="hero-float-card hero-float-card-1">
                            <div class="float-icon">&#9752;</div>
                            <div><div class="fw-semibold small">{{ $settings['hero_badge_title'] }}</div><div class="tiny text-muted">{{ $settings['hero_badge_text'] }}</div></div>
                        </div>
                        <div class="hero-float-card hero-float-card-2">
                            <div class="stars small">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <div class="tiny text-muted">{{ $settings['hero_rating_text'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        @endforeach
        </div>
        @if(count($slides) > 1)
        <div class="carousel-indicators hero-indicators">
            @foreach($slides as $i => $sl)<button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>@endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- Trust strip --}}
@if($on('trust') && !empty($settings['trust_strip']))
<div class="trust-strip">
    <div class="container">
        <div class="trust-strip-inner">
            @foreach($settings['trust_strip'] as $t)<div class="trust-strip-item"><span class="ts-icon">&#10003;</span><span>{{ $t['text'] ?? '' }}</span></div>@endforeach
        </div>
    </div>
</div>
@endif

@if($on('categories'))
{{-- Shop by Category --}}
<section class="section-pad">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="eyebrow">{{ $settings['categories_eyebrow'] }}</span>
            <h2 class="section-title">{{ $settings['categories_title'] }}</h2>
            <p class="section-sub">{{ $settings['categories_subtitle'] }}</p>
        </div>
        <div class="row g-4">
            @php
            $categoryMeta = [
                'hair-care' => ['img'=>'https://images.unsplash.com/photo-1527799820374-dcf8d9d4a388?w=700&q=80&auto=format&fit=crop','label'=>'Nourish & Strengthen'],
                'skin-care' => ['img'=>'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=700&q=80&auto=format&fit=crop','label'=>'Glow Naturally'],
                'body-care' => ['img'=>'https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?w=700&q=80&auto=format&fit=crop','label'=>'Gentle & Pure'],
                'baby-care' => ['img'=>'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?w=700&q=80&auto=format&fit=crop','label'=>'Soft & Safe'],
                'herbal-products' => ['img'=>'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?w=700&q=80&auto=format&fit=crop','label'=>'Nature\'s Best'],
                'wellness' => ['img'=>'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=700&q=80&auto=format&fit=crop','label'=>'Everyday Wellness'],
            ];
            $displayCats = $categories->take(6);
            @endphp
            @foreach($displayCats as $cat)
            @php $meta = $categoryMeta[$cat->slug] ?? ['img'=>'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?w=700&q=80&auto=format&fit=crop','label'=>'Explore']; @endphp
            <div class="col-6 col-lg-4 reveal">
                <a href="{{ route('shop',['category'=>$cat->slug]) }}" class="cat-card">
                    <div class="cat-card-img">
                        <img src="{{ \App\Support\Media::url($cat->image, $meta['img']) }}" alt="{{ $cat->name }}" loading="lazy">
                    </div>
                    <div class="cat-card-overlay">
                        <span class="cat-card-label">{{ $cat->description ? \Illuminate\Support\Str::limit($cat->description, 32) : $meta['label'] }}</span>
                        <h3 class="cat-card-title">{{ $cat->name }}</h3>
                        <span class="cat-card-link">Explore <span class="arrow">&rarr;</span></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($on('why'))
{{-- Why Choose --}}
<section class="section-pad bg-cream">
    <div class="container">
        <div class="reveal section-head text-center">
            <span class="eyebrow">{{ $settings['benefits_eyebrow'] }}</span>
            <h2 class="section-title">{{ $settings['benefits_title'] }}</h2>
            <p class="section-sub">{{ $settings['benefits_subtitle'] }}</p>
        </div>
        <div class="row g-4">
            @foreach($settings['benefits'] as $b)
            <div class="col-6 col-lg reveal">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        @if(($b['icon'] ?? '')=='leaf')<svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 22V8m0 0C8 8 4 10 2 14c4 2 7 1 10-2m0-4c4 0 8 2 10 6-4 2-7 1-10-2"/></svg>
                        @elseif(($b['icon'] ?? '')=='shield')<svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 5-3 7.5-7 9-4-1.5-7-4-7-9V6l7-3z"/><path d="M9 12l2 2 4-5"/></svg>
                        @elseif(($b['icon'] ?? '')=='badge')<svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 2l2.5 5 5.5.8-4 3.9.9 5.6-4.9-2.6L7.1 17.3 8 11.7 4 7.8 9.5 7z"/></svg>
                        @elseif(($b['icon'] ?? '')=='truck')<svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 7h11v8H3zM14 10h4l3 3v2h-7v-5z"/><circle cx="7.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/></svg>
                        @else<svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path d="M8 10h.01M16 10h.01M8 14s1.5 2 4 2 4-2 4-2"/></svg>@endif
                    </div>
                    <h5>{{ $b['title'] ?? '' }}</h5>
                    <p>{{ $b['desc'] ?? '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($on('bestsellers'))
{{-- Best Sellers --}}
<section class="section-pad" id="best-sellers">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
            <div class="section-head mb-0">
                <span class="eyebrow">{{ $settings['bestsellers_eyebrow'] }}</span>
                <h2 class="section-title mb-0">{{ $settings['bestsellers_title'] }}</h2>
                <p class="section-sub mb-0 mt-2">{{ $settings['bestsellers_subtitle'] }}</p>
            </div>
            <a href="{{ route('shop') }}" class="btn btn-outline-nx">View All Products</a>
        </div>
        <div class="row g-4">
            @forelse($featured->count() ? $featured : $newArrivals as $product)
                @include('storefront.partials.product-card', ['product' => $product])
            @empty
                <div class="col-12 text-center text-muted py-5">Products coming soon. Please add products from the admin panel.</div>
            @endforelse
        </div>
    </div>
</section>
@endif

{{-- Bundles --}}
@if($on('bundles') && ($bundles ?? collect())->count())
<section class="section-pad bg-cream" id="bundles">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
            <div class="section-head mb-0">
                <span class="eyebrow">Better Together</span>
                <h2 class="section-title mb-0">Value Bundles</h2>
                <p class="section-sub mb-0 mt-2" style="margin-left:0">Hand-picked sets at a special price. Save more when you buy together.</p>
            </div>
            <a href="{{ route('bundles') }}" class="btn btn-outline-nx">View All Bundles</a>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($bundles as $bundle)
                @include('storefront.partials.bundle-card', ['bundle' => $bundle])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Shop by concern --}}
@if($on('concern') && !empty($concerns))
<section class="cz-section section-pad" id="shop-by-concern">
    <div class="container">
        <div class="cz-head">
            @if(!empty($settings['concern_eyebrow']))<span class="eyebrow">{{ $settings['concern_eyebrow'] }}</span>@endif
            <h2 class="cz-title">{{ $settings['concern_title'] }}
                @if(!empty($settings['concern_title_accent']))<em>{{ $settings['concern_title_accent'] }}<svg class="cz-squiggle" viewBox="0 0 330 30" preserveAspectRatio="none" aria-hidden="true"><path d="M4 22 C 30 4, 52 4, 78 18 S 128 30, 156 14 S 208 2, 238 16 S 292 28, 326 8" pathLength="1"/></svg></em>@endif
            </h2>
            @if(!empty($settings['concern_subtitle']))<p class="cz-sub">{{ $settings['concern_subtitle'] }}</p>@endif
        </div>

        <ul class="cz-strips" role="list" data-cz>
            @foreach($concerns as $i => $c)
            <li class="cz-strip" style="--i:{{ $i }};--n:{{ max(4, strlen($c['title'])) }}">
                <a class="cz-link" href="{{ $c['url'] }}" aria-label="{{ $c['title'] }}">
                    <span class="cz-pic" aria-hidden="true"><img src="{{ \App\Support\Media::url($c['image'] ?? null) }}" alt="" loading="lazy"></span>
                    <span class="cz-label">{{ $c['title'] }}</span>
                    <span class="cz-foot">
                        <span class="cz-meta">{{ $c['count'] > 0 ? $c['count'].' '.($c['count'] == 1 ? 'product' : 'products') : 'Explore' }}</span>
                        <span class="cz-more">
                            <span class="cz-name">{{ $c['title'] }}</span>
                            @if($c['desc'])<span class="cz-text">{{ $c['desc'] }}</span>@endif
                            <span class="cz-row">
                                <span class="cz-thumbs">@foreach($c['thumbs'] as $t)<img src="{{ \App\Support\Media::url($t->image) }}" alt="">@endforeach</span>
                                <span class="cz-cta">Shop now <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                            </span>
                        </span>
                    </span>
                </a>
            </li>
            @endforeach
        </ul>

        @if(!empty($settings['concern_button_text']))
        <div class="text-center mt-4 pt-2"><a href="{{ \App\Support\Media::link($settings['concern_button_link'] ?? '/shop') }}" class="cz-all">{{ $settings['concern_button_text'] }} <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div>
        @endif
    </div>
</section>
@endif

@if($on('promo'))
{{-- Promotional Banner --}}
<section class="promo-banner">
    <div class="promo-banner-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 reveal">
                <span class="eyebrow text-sage">{{ $settings['promo_eyebrow'] }}</span>
                <h2 class="promo-title">{{ $settings['promo_title'] }}</h2>
                <p class="promo-text">{{ $settings['promo_text'] }}</p>
                @if($settings['promo_button_text'])<a href="{{ \App\Support\Media::link($settings['promo_button_link']) }}" class="btn btn-light btn-lg px-4 mt-2" style="color:var(--nx-green);font-weight:600;">{{ $settings['promo_button_text'] }}</a>@endif
            </div>
            <div class="col-lg-6 reveal-delay-2">
                <div class="promo-image-grid">
                    <img src="{{ \App\Support\Media::url($settings['promo_image_1']) }}" alt="{{ $settings['promo_title'] }}" class="promo-img promo-img-1" loading="lazy">
                    <img src="{{ \App\Support\Media::url($settings['promo_image_2']) }}" alt="{{ $settings['promo_title'] }}" class="promo-img promo-img-2" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Featured Collections --}}
@if($on('collections') && !empty($settings['collections']))
<section class="section-pad">
    <div class="container">
        <div class="reveal section-head text-center">
            <span class="eyebrow">{{ $settings['collections_eyebrow'] }}</span>
            <h2 class="section-title">{{ $settings['collections_title'] }}</h2>
        </div>
        <div class="row g-4">
            @foreach($settings['collections'] as $col)
            <div class="col-md-4 reveal">
                <a href="{{ \App\Support\Media::link($col['link'] ?? '/shop') }}" class="collection-card">
                    <img src="{{ \App\Support\Media::url($col['image'] ?? null) }}" alt="{{ $col['title'] ?? '' }}" loading="lazy">
                    <div class="collection-card-content">
                        <h3>{{ $col['title'] ?? '' }}</h3>
                        <p>{{ $col['desc'] ?? '' }}</p>
                        <span class="collection-btn">Shop Collection &rarr;</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($on('promise'))
{{-- Signature Promise --}}
<section class="promise-banner reveal">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow">{{ $settings['promise_eyebrow'] }}</span>
                <h2 class="section-title mb-3">{{ $settings['promise_title'] }} @if($settings['promise_title_accent'] ?? '')<span class="text-accent-serif">{{ $settings['promise_title_accent'] }}</span>@endif</h2>
                <p class="mb-0" style="color:#526057;max-width:680px;font-size:17px;line-height:1.9;">{{ $settings['promise_text'] }}</p>
            </div>
            <div class="col-lg-5">
                <div class="promise-points">
                    @foreach($settings['promise_points'] as $pt)<div class="promise-point"><span class="promise-check">&#10003;</span><span>{{ $pt['text'] ?? '' }}</span></div>@endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Testimonials --}}
@if($on('testimonials') && $testimonials->count())
<section class="section-pad bg-cream">
    <div class="container">
        <div class="reveal section-head text-center">
            <span class="eyebrow">{{ $settings['testimonials_eyebrow'] }}</span>
            <h2 class="section-title">{{ $settings['testimonials_title'] }}</h2>
            <p class="section-sub">{{ $settings['testimonials_subtitle'] }}</p>
        </div>
        <div class="row g-4">
            @foreach($testimonials as $t)
            <div class="col-md-4 reveal">
                <div class="testimonial-card">
                    <div class="testimonial-stars">@for($i=0;$i<(int)$t->rating;$i++)&#9733;@endfor</div>
                    <p class="testimonial-text">"{{ $t->message }}"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">{{ mb_substr($t->name,0,1) }}</div>
                        <div>
                            <div class="fw-semibold">{{ $t->name }}</div>
                            <div class="tiny text-muted">{{ $t->location }} <span class="text-success ms-1">&#10003; Verified Customer</span></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Blog --}}
@if($on('blog') && $posts->count())
<section class="section-pad" id="blog">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
            <div class="section-head mb-0">
                <span class="eyebrow">{{ $settings['blog_eyebrow'] }}</span>
                <h2 class="section-title mb-0">{{ $settings['blog_title'] }}</h2>
                <p class="section-sub mb-0 mt-2">{{ $settings['blog_subtitle'] }}</p>
            </div>
            <a href="{{ route('blog') }}" class="btn btn-outline-nx">View All Posts</a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-4 reveal">
                @include('storefront.partials.blog-card', ['post' => $post])
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($on('newsletter'))
{{-- Newsletter --}}
<section class="newsletter-section" id="newsletter">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 reveal">
                <span class="eyebrow text-sage">{{ $settings['newsletter_eyebrow'] }}</span>
                <h2 class="newsletter-title">{{ $settings['newsletter_title'] }}</h2>
                <p class="newsletter-text">{{ $settings['newsletter_text'] }}</p>
            </div>
            <div class="col-lg-6 reveal-delay-2">
                <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <div class="newsletter-input-wrap">
                        <input type="email" name="email" class="form-control newsletter-input" placeholder="Enter your email address" required>
                        <button class="btn btn-newsletter" type="submit">Subscribe</button>
                    </div>
                    <div class="small mt-2" style="color:rgba(255,255,255,.6);">No spam. Unsubscribe anytime.</div>
                </form>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Doctor consultation --}}
@if($on('consult'))
@php
    $waNum = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '');
    $telNum = preg_replace('/[^0-9+]/', '', $settings['phone'] ?? '');
    $bookLink = trim((string) ($settings['consult_book_link'] ?? ''))
        ? \App\Support\Media::link($settings['consult_book_link'])
        : ($waNum ? 'https://wa.me/'.$waNum.'?text='.rawurlencode('Hello, I would like to book an appointment with '.$settings['doctor_name']) : route('contact'));
    $advice = str_replace('{phone}', $settings['phone'] ?? '', $settings['consult_advice_text'] ?? '');
@endphp
<section class="consult" id="consultation">
    <div class="container">
        <div class="consult-head reveal">
            <h2>{{ $settings['consult_title'] }}</h2>
            @if(!empty($settings['consult_subtitle']))<p>{{ $settings['consult_subtitle'] }}</p>@endif
        </div>
        <div class="consult-grid">
            <div class="consult-card reveal">
                <div class="doc">
                    <img class="doc-photo" src="{{ \App\Support\Media::url($settings['doctor_photo'] ?? '', asset('images/doctor-placeholder.svg')) }}" alt="{{ $settings['doctor_name'] }}" loading="lazy">
                    <div>
                        <div class="doc-name">{{ $settings['doctor_name'] }}</div>
                        @if(!empty($settings['doctor_specialty']))<div class="doc-spec">{{ $settings['doctor_specialty'] }}</div>@endif
                        @if(!empty($settings['doctor_qualification']))<div class="doc-qual">{{ $settings['doctor_qualification'] }}</div>@endif
                    </div>
                </div>
                @if(!empty($settings['consult_mode_title']))
                <div class="consult-mode">
                    <span class="consult-mode__ic"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2.5" y="6" width="13" height="12" rx="2.5"/><path d="M15.5 10.5l6-3.5v10l-6-3.5z"/></svg></span>
                    <div><b>{{ $settings['consult_mode_title'] }}</b><span>{{ $settings['consult_mode_text'] }}</span></div>
                </div>
                @endif
                <div class="consult-actions">
                    @if(($settings['consult_profile_show'] ?? 'yes') !== 'no' && !empty($settings['consult_profile_text']))<a href="{{ \App\Support\Media::link($settings['consult_profile_link'] ?? '') }}" class="cbtn cbtn-outline">{{ $settings['consult_profile_text'] }}</a>@endif
                    @if(!empty($settings['consult_book_text']))<a href="{{ $bookLink }}" @if(str_starts_with($bookLink, 'http')) target="_blank" rel="noopener" @endif class="cbtn cbtn-dark">{{ $settings['consult_book_text'] }}</a>@endif
                </div>
            </div>
            <div class="consult-card consult-card--dark reveal">
                <h3>{{ $settings['consult_advice_title'] }}</h3>
                <p>{{ $advice }}</p>
                <ul class="consult-info">
                    @if(!empty($settings['email']))<li><span><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/></svg></span><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></li>@endif
                    @if(!empty($settings['consult_hours']))<li><span><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>{{ $settings['consult_hours'] }}</li>@endif
                </ul>
                <div class="consult-actions consult-actions--wrap">
                    @if($waNum && !empty($settings['consult_whatsapp_text']))<a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener" class="cbtn cbtn-wa">{{ $settings['consult_whatsapp_text'] }}</a>@endif
                    @if($telNum && !empty($settings['consult_call_text']))<a href="tel:{{ $telNum }}" class="cbtn cbtn-light">{{ $settings['consult_call_text'] }}</a>@endif
                    @if(!empty($settings['consult_shop_text']))<a href="{{ route('shop') }}" class="cbtn cbtn-light">{{ $settings['consult_shop_text'] }}</a>@endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Instagram / Social --}}
@if($on('instagram') && !empty($settings['instagram_images']))
<section class="section-pad">
    <div class="container">
        <div class="reveal section-head text-center">
            <span class="eyebrow">{{ $settings['instagram_handle'] }}</span>
            <h2 class="section-title">{{ $settings['instagram_title'] }}</h2>
            <p class="section-sub">{{ $settings['instagram_subtitle'] }}</p>
        </div>
        <div class="row g-2 g-md-3">
            @foreach($settings['instagram_images'] as $ig)
            <div class="col-4 col-md-2 reveal">
                <a href="{{ \App\Support\Media::link($settings['instagram']) }}" target="_blank" rel="noopener" class="insta-card">
                    <img src="{{ \App\Support\Media::url($ig['image'] ?? null) }}" alt="{{ $settings['site_name'] }} Instagram" loading="lazy">
                    <div class="insta-overlay"><span>&#9825;</span></div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ \App\Support\Media::link($settings['instagram']) }}" target="_blank" rel="noopener" class="btn btn-outline-nx">{{ $settings['instagram_title'] }}</a>
        </div>
    </div>
</section>
@endif
@endsection
