<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_date',
        'total_price'
    ];

    // RELASI KE ORDER DETAIL
    public function details()
{
    return $this->hasMany(OrderDetail::class, 'order_id');
}
}