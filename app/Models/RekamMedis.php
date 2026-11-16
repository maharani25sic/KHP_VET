<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table      = 'rekam_medis';
    protected $primaryKey = 'rekam_id';
    protected $guarded    = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }
}
