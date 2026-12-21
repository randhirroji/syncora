<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terms_and_condition extends Model
{
    protected $fillable = [
        'company_id','title','description',
        'status','created_at','updated_at'
    ];
}
