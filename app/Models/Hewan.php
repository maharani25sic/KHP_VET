<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table      = 'hewan';
    protected $primaryKey = 'hewan_id';
    protected $guarded    = [];

    public function user()
    {
        return $this->belongsTo(UserKhp::class, 'user_id', 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'hewan_id', 'hewan_id');
    }

}
