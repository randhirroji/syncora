<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role_assignment extends Model
{
    protected $fillable = [
        'company_id','user_id','user_role_id',
        'user_role_type_id','percentage','description',
        'status','created_at','updated_at'
    ];
}
