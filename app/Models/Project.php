<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'company_id','module_id','product_id','project_name',
        'project_icon','project_timezone','project_client_name',
        'project_launch_countries','project_target_audience','start_date',
        'project_type_id','end_date','total_hours','qrcode_name',
        'is_nda','nda','description','is_completed_init','is_completed',
        'status','created_at','updated_at'
    ];
}
