<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sub_goal_assign extends Model
{
    protected $fillable = [
        'user_id','sub_goal_id','status','created_at','updated_at'
    ];
}
