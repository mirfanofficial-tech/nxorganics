@extends('layouts.app', ['title' => $post->title.' | '.$settings['site_name'], 'metaDescription' => $post->excerpt])
@section('content')
<div class="page-hero">
    <div class="container reveal" style="max-width:860px;">
        <span class="eyebrow">{{ $post->date }}</span>
        <h1 class="section-title mb-2">{{ $post->title }}</h1>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container" style="max-width:860px;">
        @if($post->image)<img src="{{ \App\Support\Media::url($post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded-3 mb-4 w-100" style="max-height:460px;object-fit:cover;">@endif
        <article style="color:#526057;line-height:1.9;font-size:17px;">{!! $post->content !!}</article>
        <a href="{{ route('blog') }}" class="btn btn-outline-nx mt-4">&larr; All Posts</a>
    </div>
</div>
@if($more->count())
<section class="section-pad bg-cream pt-5">
    <div class="container">
        <h2 class="section-title mb-4">More to Read</h2>
        <div class="row g-4">@foreach($more as $post)<div class="col-md-4">@include('storefront.partials.blog-card', ['post' => $post])</div>@endforeach</div>
    </div>
</section>
@endif
@endsection
