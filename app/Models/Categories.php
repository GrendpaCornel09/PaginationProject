<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;
    protected $table='category';
    public $timestamps=false;
    protected $fillable=[
        'product_category',
    ];
    protected $guarded=[
        'id',
        'last_updated',
    ];
    public function products(){
        return $this->hasMany(Products::class,'category_id');
    }
}
