<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'company_id','name','vendor_type_id','email','country_id','phone','alt_country_id','alt_phone','associated_for','assigned_user','notes','status','created_at','updated_at'
    ];
}
