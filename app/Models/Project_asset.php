<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_asset extends Model
{
    protected $fillable = [
        'project_id','version_id','title',
        'info','link','created_by',
        'status','created_at','updated_at'
    ];
}
