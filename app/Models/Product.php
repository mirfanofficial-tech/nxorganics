<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image', 'gallery'];

    protected $fillable = [
        'category_id','name','slug','sku','short_description','description','ingredients','how_to_use',
        'price','sale_price','stock','track_stock','is_active','is_featured','image','gallery','meta_title','meta_description'
    ];
    protected $casts = [
        'is_active' => 'boolean','is_featured' => 'boolean','track_stock' => 'boolean','gallery' => 'array',
        'price' => 'decimal:2','sale_price' => 'decimal:2',
    ];

    /** Adds reviews_avg / reviews_count (approved reviews only) so cards can show real ratings. */
    public function scopeWithRating($q)
    {
        return $q->withAvg(['approvedReviews as reviews_avg' => fn ($r) => $r], 'rating')->withCount('approvedReviews as reviews_count');
    }

    /** Percentage off when a valid sale price is set, else 0. */
    public function getDiscountPercentAttribute(): int
    {
        return ($this->sale_price && $this->sale_price < $this->price && $this->price > 0)
            ? (int) round((1 - $this->sale_price / $this->price) * 100) : 0;
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function approvedReviews() { return $this->hasMany(Review::class)->where('is_approved', true); }
    public function getDisplayPriceAttribute() { return $this->sale_price ?: $this->price; }
    public function inStock(): bool { return !$this->track_stock || $this->stock > 0; }
}
