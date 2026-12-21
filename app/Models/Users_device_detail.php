<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users_device_detail extends Model
{
    protected $fillable = [
        'company_id','branch_id','user_id','device_id',
        'device_token','device_type','accuracy','location_name',
        'latitude','longitude',
        'status','created_at','updated_at'
    ];
}
