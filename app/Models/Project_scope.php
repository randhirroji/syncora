<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_scope extends Model
{
    protected $fillable = [
        'project_id','version_id','user_type_id','title',
        'description','file','created_by',
        'status','created_at','updated_at'
    ];
}
