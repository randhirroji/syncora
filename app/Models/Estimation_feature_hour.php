<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimation_feature_hour extends Model
{
    protected $fillable = [
        'estimation_feature_id','estimation_type_id','hours',
        'status','created_at','updated_at'
    ];
}
