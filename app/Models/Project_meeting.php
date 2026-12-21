<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_meeting extends Model
{
    protected $fillable = [
        'company_id','project_id','version_id','name',
        'link','description','start_date','start_time',
        'status','created_at','updated_at'
    ];
}
