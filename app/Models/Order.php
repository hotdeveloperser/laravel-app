<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'restaurant_id',
        'courier_id',
        'status',
        'total_price',
        'address_id'
    ];

    // Товари в замовленні
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Адреса доставки
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    // Клієнт
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Курʼєр
    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    // Заклад
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}