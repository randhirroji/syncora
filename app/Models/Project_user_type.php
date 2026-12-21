<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_user_type extends Model
{
    protected $fillable = [
        'company_id','project_id','version_id',
        'name','deploymant_target_id',
        'status','created_at','updated_at'
    ];
}
