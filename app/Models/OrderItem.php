<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];

    // Замовлення
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Продукт (щоб бачити назву їжі)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}