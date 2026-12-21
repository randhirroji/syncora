<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_time extends Model
{
    protected $fillable = [
        'company_id','project_id','version_id','modules_id','time',
        'status','created_at','updated_at'
    ];
}
