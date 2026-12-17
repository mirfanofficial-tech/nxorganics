@extends('layouts.app')
@section('content')
<div class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">{{ $settings['blog_eyebrow'] }}</span>
        <h1 class="section-title mb-2">{{ $settings['blog_title'] }}</h1>
        <p class="section-sub mb-0" style="margin-left:0;">{{ $settings['blog_subtitle'] }}</p>
    </div>
</div>
<div class="section-pad pt-5">
    <div class="container">
        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4 reveal">@include('storefront.partials.blog-card', ['post' => $post])</div>
            @empty
                <div class="col-12 text-center text-muted py-5">No posts yet. Please check back soon.</div>
            @endforelse
        </div>
        <div class="mt-5">{{ $posts->links() }}</div>
    </div>
</div>
@endsection
