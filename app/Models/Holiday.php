<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'company_id','financial_year_id','holiday_master_id','holiday_image',
        't_start','t_end','description',
        'status','created_at','updated_at'
    ];
}
