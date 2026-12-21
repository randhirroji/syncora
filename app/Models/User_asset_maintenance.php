<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_asset_maintenance extends Model
{
    protected $fillable = [
        'user_asset_id','date','title',
        'amount','description',
        'status','created_at','updated_at'
    ];
}
