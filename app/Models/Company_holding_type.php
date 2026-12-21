<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_holding_type extends Model
{
    protected $fillable = [
        'company_id','country_id',
        'name','description',
        'status','created_at','updated_at'
    ];
}
