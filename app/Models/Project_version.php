<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_version extends Model
{
    protected $fillable = [
        'company_id','project_id','version_name',
        'start_date','end_date','hours_allocated','description','is_default',
        'status','created_at','updated_at'
    ];
}
