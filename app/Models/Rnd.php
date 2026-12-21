<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rnd extends Model
{
    protected $fillable = [
        'company_id','project_type','project_id',
        'product_id','title','description',
        'keyword','is_completed','reason',
        'status','created_at','updated_at'
    ];
}
