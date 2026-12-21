<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_activity extends Model
{
    protected $fillable = [
        'company_id','type','type_id','sub_type_id',
        'name','status','created_at','updated_at'
    ];
}
