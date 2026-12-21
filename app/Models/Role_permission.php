<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role_permission extends Model
{
    protected $fillable = [
        'role_id','menu_id','sub_menu_id','status','created_at','updated_at'
    ];
}
