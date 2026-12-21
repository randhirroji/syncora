<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role_access extends Model
{
    protected $fillable = [
        'user_role_id','user_access_id','parent_id','is_add',
        'is_edit','is_list','is_delete',
        'is_export','order',
        'status','created_at','updated_at'
    ];
}
