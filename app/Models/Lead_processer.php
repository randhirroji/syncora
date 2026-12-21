<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead_processer extends Model
{
    protected $fillable = [
        'company_id','branch_id','user_id','status','created_at','updated_at'
    ];
}
