<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table      = 'booking';
    protected $primaryKey = 'booking_id';
    protected $guarded    = [];

    public function user()
    {
        return $this->belongsTo(UserKhp::class, 'user_id', 'user_id');
    }
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'dokter_id');
    }
    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'hewan_id', 'hewan_id');
    }
    public function pembayaranDp()
    {
        return $this->hasOne(PembayaranDp::class, 'booking_id', 'booking_id');
    }
    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class, 'booking_id', 'booking_id');
    }
}
