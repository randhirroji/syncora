<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role_responsibility extends Model
{
    protected $fillable = [
        'company_id','user_role_type_id','name','description',
        'status','created_at','updated_at'
    ];
}
