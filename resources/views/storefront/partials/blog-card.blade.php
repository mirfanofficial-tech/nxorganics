<a href="{{ route('blog.show', $post->slug) }}" class="blog-card d-flex flex-column text-decoration-none">
    <div class="blog-card-img"><img src="{{ \App\Support\Media::url($post->image, 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800&q=80&auto=format&fit=crop') }}" alt="{{ $post->title }}" loading="lazy"></div>
    <div class="blog-card-body d-flex flex-column flex-grow-1">
        <div class="blog-meta"><span>{{ $post->date }}</span><i></i><span>{{ $post->reading_time }} min read</span></div>
        <h3 class="blog-title">{{ $post->title }}</h3>
        <p class="blog-excerpt">{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}</p>
        <span class="blog-link mt-auto">Read article <span class="arrow">&rarr;</span></span>
    </div>
</a>
