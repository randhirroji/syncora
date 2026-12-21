<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role_responsibility extends Model
{
    protected $fillable = [
        'user_role_id','user_role_detail_id',
        'status','created_at','updated_at'
    ];
}
