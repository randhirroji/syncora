<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_launch_countries extends Model
{
    protected $fillable = [
        'project_id','country_id',
        'status','created_at','updated_at'
    ];
}
