<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training_user extends Model
{
    protected $fillable = [
        'training_id','user_id','is_completed',
        'status','created_at','updated_at'
    ];
}
