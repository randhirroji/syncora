<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_test_event_module extends Model
{
    protected $fillable = [
        'project_test_event_id','module_id',
        'status','created_at','updated_at'
    ];
}
