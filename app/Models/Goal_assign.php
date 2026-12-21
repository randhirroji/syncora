<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal_assign extends Model
{
    protected $fillable = [
        'user_id','goal_id','status','created_at','updated_at'
    ];
}
