<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_account extends Model
{
    protected $fillable = [
        'user_id','bank_name','account_type',
        'account_holder_type','account_name','account_number',
        'ifsc_code','mmid',
        'status','created_at','updated_at'
    ];
}
