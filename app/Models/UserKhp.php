<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserKhp extends Model
{
    protected $table      = 'user';
    protected $primaryKey = 'user_id';
    protected $guarded    = [];
}
