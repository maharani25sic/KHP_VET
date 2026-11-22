<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UserKhp extends Authenticatable
{
    protected $table      = 'user';
    protected $primaryKey = 'user_id';
    protected $guarded    = [];
    protected $hidden     = ['password'];

    public function hewans()
    {
        return $this->hasMany(Hewan::class, 'user_id', 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id', 'user_id');
    }
}