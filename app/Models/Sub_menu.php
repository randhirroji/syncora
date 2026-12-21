<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sub_menu extends Model
{
    protected $fillable = [
        'menu_id','name','code_key','status','created_at','updated_at'
    ];
}
