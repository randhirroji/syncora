<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead_type extends Model
{
    protected $fillable = [
        'name','key_code','status','created_at','updated_at'
    ];
}
