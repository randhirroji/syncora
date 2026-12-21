<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_technology extends Model
{
    protected $fillable = [
        'user_id','name','rate','status','created_at','updated_at'
    ];
}
