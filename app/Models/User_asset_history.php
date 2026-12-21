<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_asset_history extends Model
{
    protected $fillable = [
        'user_asset_id','user_id','start_date','end_date',
        'status','created_at','updated_at'
    ];
}
