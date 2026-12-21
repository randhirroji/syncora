<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_visitor extends Model
{
    protected $fillable = [
        'company_id','title','first_name',
        'middle_name','last_name','company_mobile','company_email',
        'company_name','address','photo','visit_date',
        'check_in','check_out','purpose','vehicle_number',
        'status','created_at','updated_at'
    ];
}
