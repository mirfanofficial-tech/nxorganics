<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A set of products sold together at one admin-defined price. */
class Bundle extends Model
{
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image'];

    protected $fillable = ['name','slug','tagline','description','image','price','is_active','is_featured','sort_order'];
    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function items() { return $this->hasMany(BundleItem::class); }

    /** What the same products would cost bought separately (current prices). */
    public function getRegularTotalAttribute(): float
    {
        return (float) $this->items->sum(fn ($i) => (float) ($i->product?->display_price ?? 0) * $i->quantity);
    }

    public function getSavingsAttribute(): float
    {
        return max(0, $this->regular_total - (float) $this->price);
    }

    public function getDiscountPercentAttribute(): int
    {
        $r = $this->regular_total;
        return $r > 0 && $this->savings > 0 ? (int) round($this->savings / $r * 100) : 0;
    }

    /** How many bundles can be sold right now (null = unlimited). Every component must be buyable. */
    public function available(): ?int
    {
        $min = null;
        foreach ($this->items as $i) {
            $p = $i->product;
            if (!$p || !$p->is_active) return 0;
            if ($p->track_stock) {
                $n = intdiv(max(0, (int) $p->stock), max(1, $i->quantity));
                $min = $min === null ? $n : min($min, $n);
            }
        }
        return $min;
    }

    public function inStock(): bool { return $this->items->isNotEmpty() && $this->available() !== 0; }

    public function scopeLive($q) { return $q->where('is_active', true)->has('items'); }
}
