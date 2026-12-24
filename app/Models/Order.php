<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposals::class);
    }

    public function stages()
    {
        return $this->hasMany(OrderStage::class);
    }

    public function images()
    {
        return $this->hasMany(OrderImage::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function review()
    {
        return $this->hasOne(Reviews::class);
    }
}
