<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_asset extends Model
{
    protected $fillable = [
        'company_id','user_id','asset_type_id',
        'type','name','description',
        'status','created_at','updated_at'
    ];
}
