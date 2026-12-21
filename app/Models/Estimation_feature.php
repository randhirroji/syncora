<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimation_feature extends Model
{
    protected $fillable = [
        'estimation_id','estimation_module_id','name',
        'status','created_at','updated_at'
    ];
}
