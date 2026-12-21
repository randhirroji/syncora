<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service_type extends Model
{
    protected $fillable = [
        'name','key_name','other_name',
        'status','created_at','updated_at'
    ];
}
