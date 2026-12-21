<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_expense extends Model
{
    protected $fillable = [
        'company_id','user_id','title',
        'price','date','description','is_approved',
        'status','created_at','updated_at'
    ];
}
