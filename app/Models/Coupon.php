<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code','type','value','min_order_amount','max_uses','max_uses_per_phone','used_count','starts_at','expires_at','is_active'];
    protected $casts = ['is_active'=>'boolean','starts_at'=>'datetime','expires_at'=>'datetime','value'=>'decimal:2','min_order_amount'=>'decimal:2'];

    public static function normalize(?string $code): string
    {
        return strtoupper(trim((string) $code));
    }

    public function setCodeAttribute($v): void
    {
        $this->attributes['code'] = static::normalize($v);
    }

    public static function findByCode(?string $code): ?self
    {
        return static::where('code', static::normalize($code))->first();
    }

    /** Returns a customer-facing reason this coupon cannot be used for the subtotal, or null if it can. */
    public function problemFor(float $subtotal): ?string
    {
        if (!$this->is_active) return 'This coupon is not active.';
        if ($this->starts_at && $this->starts_at->isFuture()) return 'This coupon is not valid yet.';
        if ($this->expires_at && $this->expires_at->endOfDay()->isPast()) return 'This coupon has expired.';
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) return 'This coupon has reached its usage limit.';
        if ($this->min_order_amount && $subtotal < (float) $this->min_order_amount) {
            return 'Add Rs. '.number_format((float) $this->min_order_amount - $subtotal).' more to use this coupon (minimum order Rs. '.number_format((float) $this->min_order_amount).').';
        }
        return null;
    }

    /** Customer-facing reason this phone number may not use the coupon again, or null. Cancelled orders don't count. */
    public function problemForPhone(?string $phone): ?string
    {
        if (!$this->max_uses_per_phone) return null;
        $key = Order::phoneKey($phone);
        if ($key === '') return null;
        $used = Order::where('coupon_code', $this->code)->where('phone_key', $key)->where('status', '!=', 'cancelled')->count();
        if ($used < $this->max_uses_per_phone) return null;
        return $this->max_uses_per_phone === 1
            ? 'This coupon has already been used with this phone number.'
            : "This coupon can be used {$this->max_uses_per_phone} times per phone number and you have reached that limit.";
    }

    /** Discount in rupees, never more than the subtotal. */
    public function discountFor(float $subtotal): float
    {
        $d = $this->type === 'percent' ? $subtotal * min(100, (float) $this->value) / 100 : (float) $this->value;
        return round(min($subtotal, max(0, $d)), 2);
    }
}
