<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_communication extends Model
{
    protected $fillable = [
        'company_id','user_id','user_type','message','is_readed',
        'status','created_at','updated_at'
    ];
}
