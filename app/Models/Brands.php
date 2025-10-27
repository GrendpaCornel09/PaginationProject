<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    use HasFactory;

    protected $table='brand';
    public $timestamps=false;
    protected $fillable=[
        'product_brand',
    ];
    protected $guarded=[
        'id',
        'last_updated',
    ];
    public function products(){
        return $this->hasMany(Products::class,'brand_id');
    }
}
