<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_third_party extends Model
{
    protected $fillable = [
        'project_id','version_id','module_id','title','description','link',
        'status','created_at','updated_at'
    ];
}
