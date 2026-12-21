<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_meeting_user extends Model
{
    protected $fillable = [
        'project_id','project_meeting_id','user_id',
        'status','created_at','updated_at'
    ];
}
