<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_email_footer extends Model
{
    protected $fillable = [
        'company_id','logo','email','phone_number','address',
        'facebook','linkedin','twitter',
        'facebook_link','linkedin_link','twitter_link',
        'footer_header','footer_body',
        'status','created_at','updated_at'
    ];
}
