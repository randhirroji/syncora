<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $fillable = [
        'company_id','name','user_id','status','created_at','updated_at'
    ];
}
