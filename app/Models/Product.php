<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'price',
        'stock'
    ];

    // RELASI KE ORDER DETAIL
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'product_id');
    }
}