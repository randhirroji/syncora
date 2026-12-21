<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_time_hour extends Model
{
    protected $fillable = [
        'project_id','project_time_id',
        'delivery_department_id','time',
        'status','created_at','updated_at'
    ];
}
