<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity_user extends Model
{
    protected $fillable = [
        'activity_id','user_id','is_completed',
        'status','created_at','updated_at'
    ];
}
