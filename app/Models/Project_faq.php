<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_faq extends Model
{
    protected $fillable = [
        'project_id','version_id','q_user_id',
        'a_user_id','question','answer',
        'status','created_at','updated_at'
    ];
}
