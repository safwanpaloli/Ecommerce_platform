<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
    ];
    
    function cart(){
        return $this->hasMany('cart', 'product_id', 'id');
    }
}
