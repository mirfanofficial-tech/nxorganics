<?php
namespace App\Models;

use App\Support\SiteDefaults;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];
    private const CACHE_KEY = 'site.settings.v1';

    protected static function booted(): void
    {
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Defaults merged with saved overrides (JSON decoded), cached. */
    public static function merged(): array
    {
        $cached = static::cachedMerged();

        // The cache can predate keys added in a newer release (it is kept forever). Fill any gaps from the
        // defaults so a deploy never causes 'Undefined array key' errors before the cache is rebuilt.
        static $defaults = null;
        $defaults ??= SiteDefaults::all();
        return $cached + $defaults;
    }

    private static function cachedMerged(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $defaults = SiteDefaults::all();
            try {
                $saved = static::query()->pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                return $defaults;
            }
            $merged = $defaults;
            foreach ($saved as $key => $value) {
                if (is_array($defaults[$key] ?? null)) {
                    $decoded = is_string($value) ? json_decode($value, true) : null;
                    if (is_array($decoded)) {
                        $merged[$key] = $decoded;
                    }
                } elseif ($value !== null && $value !== '') {
                    $merged[$key] = $value;
                } elseif (!array_key_exists($key, $defaults)) {
                    $merged[$key] = $value;
                } elseif ($value === '' && $defaults[$key] === '') {
                    $merged[$key] = '';
                }
            }
            return $merged;
        });
    }

    public static function get($key, $default = null)
    {
        return static::merged()[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
