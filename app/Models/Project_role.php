<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_role extends Model
{
    protected $fillable = [
        'project_id','version_id','role_id',
        'user_id','created_by',
        'status','created_at','updated_at'
    ];
}
