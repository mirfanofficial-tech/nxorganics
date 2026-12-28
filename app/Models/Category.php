<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image'];

    protected $fillable = ['name','slug','parent_id','image','description','is_active','sort_order','meta_title','meta_description'];
    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('nav.categories'));
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('nav.categories'));
    }

    public function parent() { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
    public function products() { return $this->hasMany(Product::class); }
}
