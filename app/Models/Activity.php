<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'company_id','type','type_id','title',
        'description','date','time','is_completed',
        'status','created_at','updated_at'
    ];
}
