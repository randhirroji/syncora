<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_rnd_user extends Model
{
    protected $fillable = [
        'project_rnd_id','user_id',
        'status','created_at','updated_at'
    ];
}
