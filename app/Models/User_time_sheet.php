<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_time_sheet extends Model
{
    protected $fillable = [
        'company_id','branch_id','user_id','project_id', 'work_type_id','project_version_id',
        'project_module_id','project_rnd_id','project_developent_id','project_issue_id',
        'project_change_request_id','training_id','rnd_id','activity_id','time_sheet_type_id',
        'sheet_date','hours','minutes','title','description',
        'is_approved','approved_by','approved_date',
        'status','created_at','updated_at'
    ];
}
