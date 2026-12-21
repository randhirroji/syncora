<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users_access extends Model
{
    protected $fillable = [
        'company_id','project_id','date','name',
        'access_link','access_user_id','access_password',
        'access_details','assigned_by','user_id',
        'status','created_at','updated_at'
    ];
}
