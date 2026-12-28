<?php
namespace App\Support;

use App\Models\Setting;

/** Shared load/save logic for the settings-style admin pages. */
class SettingsForm
{
    /** Current values; external default image URLs are blanked so FileUpload fields start empty. */
    public static function load(): array
    {
        $values = Setting::merged();
        array_walk_recursive($values, function (&$v, $k) {
            if (is_string($v) && preg_match('#^https?://images\.unsplash\.com#', $v) && str_contains((string) $k, 'image')) {
                $v = null;
            }
        });
        return $values;
    }

    public static function persist(array $state): void
    {
        foreach ($state as $key => $value) {
            // replaced / cleared logo or favicon: remove the old uploaded file
            if (in_array($key, ['site_logo', 'footer_logo', 'site_favicon', 'admin_logo'], true)) {
                $old = (string) Setting::get($key);
                if ($old !== '' && $old !== (string) $value && !preg_match('#^(https?:)?//#', $old) && !str_contains($old, '..')) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($old);
                }
            }
            if (is_array($value)) {
                $value = json_encode(array_values($value));
            }
            Setting::set($key, $value ?? '');
        }
        Setting::flush();
    }
}
