<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_issue_comment extends Model
{
    protected $fillable = [
        'project_id','project_issue_id','assigned_to',
        'description','file','created_by',
        'status','created_at','updated_at'
    ];
}
