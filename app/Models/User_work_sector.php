<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_work_sector extends Model
{
    protected $fillable = [
        'company_id','user_id','work_sector_id',
        'status','created_at','updated_at'
    ];
}
