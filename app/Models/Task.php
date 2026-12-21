<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'company_id','financial_year_id','goal_id','sub_goal_id','task','description','start_date','end_date','task_type_id','is_completed','status','created_at','updated_at'
    ];
}
