<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_update extends Model
{
    protected $fillable = [
        'project_id','version_id','user_id',
        'company_id','modules_id','deployment_target_id','delivery_date',
        'release_note','url','upload',
        'status','created_at','updated_at'
    ];
}
