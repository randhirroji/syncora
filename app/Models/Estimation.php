<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimation extends Model
{
    protected $fillable = [
        'company_id','name','description','testing','estimation_type',
        'status','created_at','updated_at'
    ];
}
