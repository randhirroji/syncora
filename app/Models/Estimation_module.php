<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimation_module extends Model
{
    protected $fillable = [
        'estimation_id','name','description',
        'status','created_at','updated_at'
    ];
}
