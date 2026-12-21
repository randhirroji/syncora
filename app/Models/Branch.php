<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'company_id','name',
        'email','alt_email','contact','country_id',
        'alt_country_id','alt_contact','person_title','person_first_name',
        'person_middle_name','person_last_name','person_role',
        'valid_till','logo','p_country','p_state',
        'p_city','p_postal_address','p_zip',
        'p_nearest_landmark','same_as','c_country',
        'c_state','c_city','c_postal_address',
        'c_zip','c_nearest_landmark','pan_card',
        'gstin_no','licence_no','date_of_incorporation',
        'facebook_link','linkedin_link','twitter_link',
        'website','password','admin_type',
        'verification_code','is_verified','last_login_ip',
        'last_login_time','hash_token','module_access',
        'status','created_at','updated_at'
    ];
}
