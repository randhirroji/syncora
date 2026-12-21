<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    protected $fillable = [
        'user_name','login_email','password','profile_image', 'verification_code','last_login_ip','last_login_time','hash_token','status','created','updated'
    ];
}
