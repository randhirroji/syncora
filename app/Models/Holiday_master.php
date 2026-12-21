<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday_master extends Model
{
    protected $fillable = [
        'company_id','country_id','name','description','status','created_at','updated_at'
    ];
}
