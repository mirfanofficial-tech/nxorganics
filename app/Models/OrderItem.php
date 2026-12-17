<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Single place where order lines move stock and keep the order totals in sync, so checkout
 * and every admin edit (add / change / remove a line) behave identically.
 * Lines of cancelled orders never touch stock (the order's cancel hook already returned it).
 */
class OrderItem extends Model
{
    protected $fillable = ['order_id','product_id','bundle_id','product_name','price','quantity','total'];
    protected $casts = ['price'=>'decimal:2','total'=>'decimal:2'];

    protected static function booted(): void
    {
        static::saving(function (OrderItem $i) {
            if (!$i->product_name) $i->product_name = $i->bundle_id ? (Bundle::find($i->bundle_id)?->name ?? 'Bundle') : (Product::find($i->product_id)?->name ?? 'Item');
            $i->quantity = max(1, (int) $i->quantity);
            $i->total = round((float) $i->price * $i->quantity, 2);
        });
        static::created(function (OrderItem $i) {
            if ($i->orderIsActive()) static::moveLine($i->product_id, $i->bundle_id, -$i->quantity);
            $i->order?->recalculate();
        });
        static::updated(function (OrderItem $i) {
            if ($i->orderIsActive() && $i->wasChanged(['product_id', 'bundle_id', 'quantity'])) {
                static::moveLine($i->getOriginal('product_id'), $i->getOriginal('bundle_id'), (int) $i->getOriginal('quantity'));
                static::moveLine($i->product_id, $i->bundle_id, -$i->quantity);
            }
            $i->order?->recalculate();
        });
        static::deleted(function (OrderItem $i) {
            if ($i->orderIsActive()) static::moveLine($i->product_id, $i->bundle_id, $i->quantity);
            $i->order?->recalculate();
        });
    }

    private function orderIsActive(): bool
    {
        $o = $this->order;
        return $o && $o->status !== 'cancelled';
    }

    /** Moves stock for a line: a plain product, or every component of a bundle times the quantity. */
    public static function moveLine($productId, $bundleId, int $delta): void
    {
        if ($bundleId) {
            foreach (BundleItem::where('bundle_id', $bundleId)->get() as $bi) static::moveStock($bi->product_id, $delta * $bi->quantity);
            return;
        }
        static::moveStock($productId, $delta);
    }

    public static function moveStock($productId, int $delta): void
    {
        if (!$productId || $delta === 0) return;
        $p = Product::find($productId);
        if ($p && $p->track_stock) $p->forceFill(['stock' => max(0, (int) $p->stock + $delta)])->saveQuietly();
    }

    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function bundle() { return $this->belongsTo(Bundle::class); }
}
