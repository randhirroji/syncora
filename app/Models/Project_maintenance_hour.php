<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_maintenance_hour extends Model
{
    protected $fillable = [
        'project_maintenance_id','hours','status','created_at','updated_at'
    ];
}
