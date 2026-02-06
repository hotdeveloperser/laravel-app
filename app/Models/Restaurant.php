<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['user_id','name','description','city','is_active'];

    public function products() {
        return $this->hasMany(Product::class);
    }
}
