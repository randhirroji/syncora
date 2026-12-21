<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_module extends Model
{
    protected $fillable = [
        'project_id','version_id','module_id','user_type_id',
        'name','total_hours','start_date',
        'end_date','is_assign','created_by',
        'status','created_at','updated_at'
    ];
}
