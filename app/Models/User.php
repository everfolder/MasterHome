<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['fio', 'login', 'phone', 'email', 'role', 'password', 'is_blocked'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function executorProfile()
    {
        return $this->hasOne(ExecutorProfile::class);
    }

    public function executorServices()
    {
        return $this->hasMany(ExecutorService::class);
    }

    public function customerOrders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function executorOrders()
    {
        return $this->hasMany(Order::class, 'executor_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Reviews::class, 'executor_id');
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Reviews::class, 'customer_id');
    }
}
