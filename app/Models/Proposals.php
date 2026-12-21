<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposals extends Model
{
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }
}
