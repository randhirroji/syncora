<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = [
        'company_id','financial_year_id','name',
        'description','start_date','end_date','is_completed',
        'status','created_at','updated_at'
    ];
}
