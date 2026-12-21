<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_asset_type extends Model
{
    protected $fillable = [
        'company_id','user_id','name','status','created_at','updated_at'
    ];
}
