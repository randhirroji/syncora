<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deployment_target extends Model
{
    protected $fillable = [
        'company_id','name',
        'status','created_at','updated_at'
    ];
}
