<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model {
    protected $fillable = ['name','location','message','rating','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
}
