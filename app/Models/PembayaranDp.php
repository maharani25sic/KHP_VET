<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranDp extends Model
{
    protected $table      = 'pembayaran_dp';
    protected $primaryKey = 'pembayaran_id';
    protected $guarded    = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }
}
