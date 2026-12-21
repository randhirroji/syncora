<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_notification extends Model
{
    protected $fillable = [
        'company_id','user_id','type_key','sub_type_key','name',
        'description','is_readed',
        'status','created_at','updated_at'
    ];
}
