<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image'];

    protected $fillable = ['title', 'slug', 'excerpt', 'image', 'content', 'is_published', 'published_at', 'sort_order'];
    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Estimated minutes to read (200 wpm), at least 1. */
    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }

    public function getDateAttribute()
    {
        return ($this->published_at ?? $this->created_at)->format('F j, Y');
    }
}
