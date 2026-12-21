<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task_comment extends Model
{
    protected $fillable = [
        'task_id','user_id','description','hours','minute','status','created_at','updated_at'
    ];
}
