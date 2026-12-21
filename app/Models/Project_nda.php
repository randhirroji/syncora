<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_nda extends Model
{
    protected $fillable = [
        'company_id','project_id','nda_name',
        'start_date','end_date','description',
        'status','created_at','updated_at'
    ];
}
