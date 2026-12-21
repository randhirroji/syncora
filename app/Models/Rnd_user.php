<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rnd_user extends Model
{
    protected $fillable = [
        'rnd_id','user_id','is_completed',
        'status','created_at','updated_at'
    ];
}
