<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role_history extends Model
{
    protected $fillable = [
        'company_id','user_id','role_id',
        'start_date','end_date',
        'status','created_at','updated_at'
    ];
}
