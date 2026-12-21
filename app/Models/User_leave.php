<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_leave extends Model
{
    protected $fillable = [
        'company_id','user_id','leave_type','leave_hours','from_time','to_time',
        'from_date','to_date','leave_reason','accept_comment','accept_user_id',
        'status','created_at','updated_at'
    ];
}
