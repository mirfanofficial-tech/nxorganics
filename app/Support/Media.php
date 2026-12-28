<?php
namespace App\Support;

class Media
{
    /** Absolute URL for an uploaded path (storage disk) or an external URL. */
    const PLACEHOLDER = 'https://images.unsplash.com/photo-1471193945509-9ad0617afabf?w=900&q=80&auto=format&fit=crop';

    /** Local placeholder for admin tables (never depends on an external site). */
    public static function adminPlaceholder(): string
    {
        return asset('images/placeholder.svg');
    }

    public static function url(?string $value, ?string $fallback = null): ?string
    {
        if (!$value) return $fallback ?? self::PLACEHOLDER;
        if (preg_match('#^(https?:)?//#', $value)) return $value;
        return asset('storage/' . ltrim($value, '/'));
    }

    /** Normalise admin-entered links: absolute, anchors, tel/mailto stay; paths get the site URL. */
    public static function link(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') return '#';
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $value)) return $value;
        return url($value);
    }
}
