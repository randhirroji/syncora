<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'role_id','company_id','branch_id','division_id','emp_id','machine_id','user_type_id',
        'skype_id','title','first_name','middle_name','last_name','email','password',
        'email_personal','email_personal_verify','work_sector','join_date','profile_image','dob','country_id',
        'contact_no','whats_app','linkedin','p_postal_address','p_city',
        'p_country','p_state','c_country','c_state',
        'p_zip','p_nearest_landmark','same_as','c_postal_address','c_city',
        'c_zip','c_nearest_landmark','adhar_card','adhar_card_file','pan_card',
        'pan_card_file','voter_card','voter_card_file','blood_group_report','blood_group_report_file','offer_letter_file',
        'is_update','is_verified','security_code','last_login_ip','last_login_time','incorporation_date',
        'verification_code','status','created_at','updated_at'
    ];
}
