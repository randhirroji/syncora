<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_activity extends Model
{
    protected $fillable = [
        'company_id','user_id','type','type_id','sub_type_id',
        'name','status','created_at','updated_at'
    ];
}
