<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor_service extends Model
{
    protected $fillable = [
        'vendor_id','company_id','service_name'.'service_cost','status','created_at','updated_at'
    ];
}
