<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_note extends Model
{
    protected $fillable = [
        'project_id','version_id','assign_users',
        'note_text',
        'status','created_at','updated_at'
    ];
}
