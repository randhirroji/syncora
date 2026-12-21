<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_note_user extends Model
{
    protected $fillable = [
        'project_id','project_note_id','user_id',
        'status','created_at','updated_at'
    ];
}
