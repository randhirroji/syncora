<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business_type extends Model
{
    protected $fillable = [
        'country_id','name','status','created_at','updated_at'
    ];
}
