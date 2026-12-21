<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_location extends Model
{
    protected $fillable = [
        'company_id','branch_id','user_id','location_name','address',
        'device_type','accuracy','latitude','longitude','is_primary',
        'status','created_at','updated_at'
    ];
}
