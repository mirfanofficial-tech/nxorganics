<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Banner extends Model {
    use \App\Models\Concerns\CleansUpFiles;

    protected array $fileColumns = ['image'];

    protected $fillable = ['title','image','link','position','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
}
