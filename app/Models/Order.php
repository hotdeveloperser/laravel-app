<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id','restaurant_id','courier_id',
        'status','total_price','address_id'
    ];

    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    public function address() {
        return $this->belongsTo(Address::class);
    }
}
