<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role extends Model
{
    protected $fillable = [
        'name','description','company_id',
        'status','created_at','updated_at'
    ];
}
