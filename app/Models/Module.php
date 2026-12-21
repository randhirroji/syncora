<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'company_id','module_name','total_hours','status','created_at','updated_at'
    ];
}
