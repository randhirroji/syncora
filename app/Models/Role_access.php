<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role_access extends Model
{
    protected $fillable = [
        'role_id','role_common_access_id','parent_id','is_add',
        'is_edit','is_list','is_delete',
        'is_export','order',
        'status','created_at','updated_at'
    ];
}
