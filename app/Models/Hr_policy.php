<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hr_policy extends Model
{
    protected $fillable = [
        'company_id','title','policy_date','upload_file','remark','status','created_at','updated_at'
    ];
}
