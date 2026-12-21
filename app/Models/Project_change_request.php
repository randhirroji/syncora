<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_change_request extends Model
{
    protected $fillable = [
        'project_id','version_id','modules_id','test_case_id',
        'title','details','steps','priority','consumed_by','hours',
        'image_link','deployment_target_id','assign_user_id','created_by',
        'status','created_at','updated_at'
    ];
}
