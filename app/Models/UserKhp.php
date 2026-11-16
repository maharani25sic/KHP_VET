<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserKhp extends Model
{
    protected $table      = 'user';
    protected $primaryKey = 'user_id';
    protected $guarded    = [];

    public function hewans()
{
    return $this->hasMany(Hewan::class, 'user_id', 'user_id');
}

public function bookings()
{
    return $this->hasMany(Booking::class, 'user_id', 'user_id');
}

}


