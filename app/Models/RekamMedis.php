<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table      = 'rekam_medis';
    protected $primaryKey = 'rm_id';
    protected $guarded    = [];

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'hewan_id', 'hewan_id');
    }
}
