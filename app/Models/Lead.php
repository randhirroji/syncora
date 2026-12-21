<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'company_id','branch_id','goal_id','processer_ids','lead_type_id','lead_icon',
        'client_name','business_name','source','email','phonne_country_id','phone',
        'address','country_id','state_id','city','zipcode',
        'website','skype','linkedin','twitter','facebook',
        'whatsapp','notes','lead_generator_id','is_completed',
        'status','created_at','updated_at'
    ];
}
