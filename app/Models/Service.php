<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'company_id','name','description',
        'service_type_id',
        'status','created_at','updated_at'
    ];
}
