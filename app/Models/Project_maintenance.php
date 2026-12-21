<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_maintenance extends Model
{
    protected $fillable = [
        'company_id','user_id','project_id',
        'version_id','name','description','hours',
        'status','created_at','updated_at'
    ];
}
