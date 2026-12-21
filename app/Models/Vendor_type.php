<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor_type extends Model
{
    protected $fillable = [
        'type_name','type_description','company_id','status','created_at','updated_at'
    ];
}
