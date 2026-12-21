<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'company_id','branch_id','title',
        'first_name','middle_name','last_name',
        'country_id','username','email',
        'password','profile_image','qrcode_name','qrcode_password','qrcode_password_date','verification_code',
        'status','created_at','updated_at'
    ];
}
