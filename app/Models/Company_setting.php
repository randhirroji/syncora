<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_setting extends Model
{
    protected $fillable = [
        'company_id','financial_year_id','is_sunday_off',
        'is_monday_off','is_tuesday_off','is_wednesday_off',
        'is_thursday_off','is_friday_off','is_saturday_off',
        'casual_leave','sick_leave','work_hour',
        'lunch_start_time','lunch_end_time','tea_start_time','tea_end_time',
        'status','created_at','updated_at'
    ];
}
