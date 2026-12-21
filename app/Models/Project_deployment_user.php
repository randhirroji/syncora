<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_deployment_user extends Model
{
    protected $fillable = [
        'project_id','project_deployment_id','user_id',
        'status','created_at','updated_at'
    ];
}
