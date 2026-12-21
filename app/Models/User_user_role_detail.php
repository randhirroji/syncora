<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_user_role_detail extends Model
{
    protected $fillable = [
        'user_id','user_role_type_id','percentage','status','created_at','updated_at'
    ];
}
