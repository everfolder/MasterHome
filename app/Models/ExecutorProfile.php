<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutorProfile extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function portfolioImages()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
