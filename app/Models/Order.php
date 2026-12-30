<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number','user_id','customer_name','customer_email','customer_phone','phone_key','shipping_address','city','state','postal_code',
        'subtotal','shipping_cost','discount','coupon_code','total','total_manual','payment_method','payment_status','payment_reference','paid_at','payment_meta','status','notes','admin_notes'
    ];
    protected $casts = ['payment_meta'=>'array','paid_at'=>'datetime','total_manual'=>'boolean','subtotal'=>'decimal:2','shipping_cost'=>'decimal:2','discount'=>'decimal:2','total'=>'decimal:2'];

    /** Canonical phone identity: digits only, last 10 — so 0300-1234567, +92 300 1234567 and 923001234567 match. */
    public static function phoneKey(?string $phone): string
    {
        $d = preg_replace('/\D+/', '', (string) $phone);
        return strlen($d) > 10 ? substr($d, -10) : $d;
    }

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            if (!$o->order_number) $o->order_number = 'NX-'.strtoupper(\Illuminate\Support\Str::random(8));
        });
        static::saving(function (Order $o) {
            if ($o->isDirty('customer_phone') || !$o->phone_key) $o->phone_key = static::phoneKey($o->customer_phone);
            // Totals are always derived: subtotal from the lines, total from subtotal − discount + shipping.
            if ($o->exists) {
                $o->subtotal = (float) $o->items()->sum('total');
                if (!$o->total_manual) $o->total = max(0, round($o->subtotal - (float) $o->discount + (float) $o->shipping_cost, 2));
            }
        });
        // Deleting a live order puts its stock and coupon use back (lines are removed by the DB cascade).
        static::deleting(function (Order $o) {
            if ($o->status === 'cancelled') return;
            foreach ($o->items()->get() as $item) OrderItem::moveLine($item->product_id, $item->bundle_id, $item->quantity);
            if ($o->coupon_code && ($c = Coupon::findByCode($o->coupon_code))) {
                Coupon::where('id', $c->id)->where('used_count', '>', 0)->decrement('used_count');
            }
        });

        // Tell the customer when the status changes (after the response so the admin action stays fast).
        static::updated(function (Order $o) {
            if ($o->wasChanged('status') && filled($o->customer_email)) {
                dispatch(fn () => \App\Support\OrderNotifier::statusChanged($o))->afterResponse();
            }
        });

        // Cancelling an order puts its units back on the shelf (and un-cancelling takes them off again).
        static::updated(function (Order $o) {
            if (!$o->wasChanged('status')) return;
            $was = $o->getOriginal('status');
            $dir = match (true) {
                $o->status === 'cancelled' && $was !== 'cancelled' => 1,
                $was === 'cancelled' && $o->status !== 'cancelled' => -1,
                default => 0,
            };
            if ($dir === 0) return;

            // The coupon use is returned on cancel and re-counted on un-cancel.
            if ($o->coupon_code && ($coupon = Coupon::findByCode($o->coupon_code))) {
                $dir > 0 ? $coupon->where('id', $coupon->id)->where('used_count', '>', 0)->decrement('used_count') : $coupon->increment('used_count');
            }
            foreach ($o->items()->get() as $item) OrderItem::moveLine($item->product_id, $item->bundle_id, $dir * $item->quantity);
        });
    }

    /** Re-derive subtotal/total from the lines without firing events. */
    public function recalculate(): void
    {
        $subtotal = (float) $this->items()->sum('total');
        $this->forceFill(['subtotal' => $subtotal] + ($this->total_manual ? [] : [
            'total' => max(0, round($subtotal - (float) $this->discount + (float) $this->shipping_cost, 2)),
        ]))->saveQuietly();
    }

    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }
}
