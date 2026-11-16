<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table      = 'dokter';
    protected $primaryKey = 'dokter_id';
    protected $guarded    = [];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'dokter_id', 'dokter_id');
    }

}
