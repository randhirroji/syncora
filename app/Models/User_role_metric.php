<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_role_metric extends Model
{
    protected $fillable = [
        'user_id','role_metric_id','value',
        'status','created_at','updated_at'
    ];
}
