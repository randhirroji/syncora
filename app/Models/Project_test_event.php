<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_test_event extends Model
{
    protected $fillable = [
        'project_id','version_id','type_id','platform_id',
        'title','description',
        'status','created_at','updated_at'
    ];
}
