<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_dependencie extends Model
{
    protected $fillable = [
        'company_id','project_id','version_id','link',
        'name','description','is_completed','completed_date',
        'status','created_at','updated_at'
    ];
}
