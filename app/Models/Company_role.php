<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_role extends Model
{
    protected $fillable = [
        'company_id','name','description','status','created_at','updated_at'
    ];
}
