<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioImage extends Model
{
    public function executorProfile()
    {
        return $this->belongsTo(ExecutorProfile::class);
    }
}
