<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead_goal extends Model
{
    protected $fillable = [
        'company_id','goal_icon','goal_title','goal_defination','target_audience',
        'industry','allocation','source_to_consider','no_of_target_lead','start_time',
        'end_time','is_goal_selected','status','created_at','updated_at'
    ];
}
