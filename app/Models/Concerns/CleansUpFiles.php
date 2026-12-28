<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Deletes uploaded files from the public disk when a record's image is replaced, cleared or the record is deleted,
 * so replaced images do not pile up in storage. External URLs and shared paths are never touched.
 * Models list their file columns in $fileColumns.
 */
trait CleansUpFiles
{
    public static function bootCleansUpFiles(): void
    {
        static::updated(function ($model) {
            foreach ($model->fileColumns ?? [] as $col) {
                if (!$model->wasChanged($col)) continue;
                $old = self::fileList($model->getOriginal($col));
                $new = self::fileList($model->{$col});
                self::purge(array_diff($old, $new), $model, $col);
            }
        });

        static::deleted(function ($model) {
            foreach ($model->fileColumns ?? [] as $col) {
                self::purge(self::fileList($model->{$col}), $model, $col);
            }
        });
    }

    private static function fileList($value): array
    {
        if (is_string($value) && str_starts_with(trim($value), '[')) $value = json_decode($value, true);
        return array_values(array_filter((array) $value, fn ($v) => is_string($v) && $v !== ''));
    }

    private static function purge(array $paths, $model, string $col): void
    {
        foreach ($paths as $path) {
            if (preg_match('#^(https?:)?//#', $path) || str_contains($path, '..')) continue;
            // keep the file if another record still uses it
            $inUse = $model->newQuery()->withoutGlobalScopes()->where($model->getKeyName(), '!=', $model->getKey())
                ->where($col, 'like', '%'.addcslashes($path, '%_\\').'%')->exists();
            if (!$inUse) Storage::disk('public')->delete($path);
        }
    }
}
