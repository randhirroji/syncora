<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_rnd_log extends Model
{
    protected $fillable = [
        'project_rnd_id','user_id','title','description',
        'status','created_at','updated_at'
    ];
}
