<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MenuItem extends Model
{
    protected $fillable = ['title','url','location','sort_order','is_active'];
    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    public static function flush(): void
    {
        foreach (['header', 'footer', 'support'] as $l) Cache::forget("menu.$l");
    }

    /** Active items for a location; falls back to defaults when none are configured. */
    public static function forLocation(string $location)
    {
        return Cache::remember("menu.$location", 600, function () use ($location) {
            $items = static::where('location', $location)->where('is_active', true)->orderBy('sort_order')->get();
            if ($items->isNotEmpty()) return $items;
            return collect(static::defaults()[$location] ?? [])->map(fn ($r) => (object) ['title' => $r[0], 'url' => $r[1]]);
        });
    }

    public static function defaults(): array
    {
        return [
            'header' => [['Bundles', '/bundles'], ['About', '/page/about-us'], ['Blog', '/blog'], ['Contact', '/contact']],
            'footer' => [['Home', '/'], ['Shop', '/shop'], ['Bundles', '/bundles'], ['About Us', '/page/about-us'], ['Blog', '/blog'], ['Contact', '/contact']],
            'support' => [['Track Order', '/track-order'], ['Shipping Policy', '/page/shipping-policy'], ['Return & Privacy', '/page/privacy-policy'], ['Terms & Conditions', '/page/terms-and-conditions'], ['FAQs / Contact', '/contact']],
        ];
    }
}
