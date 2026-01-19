<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
   protected $table = 'cart_products';

   protected $fillable = [
        'user_id',
        'product_id',
        'quantity'
    ];

    function product(){
       return $this->belongsTo(Product::class);
    }

    function user()
    {
        return $this->belongsTo(User::class);
    }
}
