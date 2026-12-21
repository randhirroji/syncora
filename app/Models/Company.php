<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name','email','alt_email','country_id','contact','alt_country_id','alt_contact',
        'person_title','person_first_name','person_middle_name','person_last_name',
        'person_role','created_date','valid_till','logo',
        'p_postal_address','p_country','p_state','p_city','p_zip','p_nearest_landmark','same_as',
        'c_postal_address','c_country','c_state','c_city','c_zip','c_nearest_landmark','business_type_id',
        'pan_card','gstin_no','licence_no','pan_card_file','gstin_no_file','licence_no_file',
        'date_of_incorporation','facebook_link','number_of_employees','industry',
        'linkedin_link','twitter_link','website','password','admin_type',
        'verification_code','is_verified','is_update','last_login_ip','last_login_time','hash_token',
        'module_access','common_company_id','status','created_at','updated_at'
    ];
}
