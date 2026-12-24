<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderImage extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
