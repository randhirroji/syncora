<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_communication extends Model
{
    protected $fillable = [
        'company_id','user_type','message','is_readed',
        'status','created_at','updated_at'
    ];
}
