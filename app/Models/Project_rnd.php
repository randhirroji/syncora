<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_rnd extends Model
{
    protected $fillable = [
        'project_id','version_id','module_id','title','description',
        'status','created_at','updated_at'
    ];
}
