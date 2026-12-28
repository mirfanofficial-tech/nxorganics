<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HomeSlider extends Model {
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image'];

    protected $fillable = ['title','subtitle','image','button_text','button_link','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
}
