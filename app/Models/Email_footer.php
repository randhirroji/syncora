<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Email_footer extends Model
{
    protected $fillable = [
        'logo','email','phone_number','address',
        'facebook','linkedin','twitter',
        'facebook_link','linkedin_link','twitter_link',
        'footer_header','footer_body',
        'status','created_at','updated_at'
    ];
}
