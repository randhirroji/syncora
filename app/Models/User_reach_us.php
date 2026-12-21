<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_reach_us extends Model
{
    protected $fillable = [
        'email','phone','message','status','created_at','updated_at'
    ];
}
