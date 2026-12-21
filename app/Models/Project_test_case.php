<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_test_case extends Model
{
    protected $fillable = [
        'project_id','version_id','modules_id',
        'title','description',
        'status','created_at','updated_at'
    ];
}
