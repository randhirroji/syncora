<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch_role extends Model
{
    protected $fillable = [
        'name','company_id','status','created_at','updated_at'
    ];
}
