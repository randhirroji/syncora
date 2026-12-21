<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_completion extends Model
{
    protected $fillable = [
        'company_id','project_id','user_id','title',
        'link','status','created_at','updated_at'
    ];
}
