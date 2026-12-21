<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work_sector extends Model
{
    protected $fillable = [
        'name','company_id','status','created_at','updated_at'
    ];
}
