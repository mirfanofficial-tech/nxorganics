<a href="{{ route('blog.show', $post->slug) }}" class="blog-card d-block text-decoration-none">
    <div class="blog-card-img"><img src="{{ \App\Support\Media::url($post->image, 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800&q=80&auto=format&fit=crop') }}" alt="{{ $post->title }}" loading="lazy"></div>
    <div class="blog-card-body">
        <div class="blog-meta">{{ $post->date }}</div>
        <h3 class="blog-title">{{ $post->title }}</h3>
        <p class="blog-excerpt">{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}</p>
        <span class="blog-link">Read More &rarr;</span>
    </div>
</a>
