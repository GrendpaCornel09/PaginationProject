<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    public $timestamps=false;
    protected $fillable=[
        'product_name',
        'product_description',
        'price',
        'stock',
        'category_id',
        'brand_id',
    ];

    protected $guarded=[
        'id',
        'last_updated',
    ];

    public function category(){
        return $this->belongsTo(Categories::class,'category_id');
    }

    public function brand(){
        return $this->belongsTo(Brands::class,'brand_id');
    }
}
