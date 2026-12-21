<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_task extends Model
{
    protected $fillable = [
        'company_id','user_id','project_id','version_id',
        'project_module_id','name','description',
        'hours','minute','date',
        'status','created_at','updated_at'
    ];
}
