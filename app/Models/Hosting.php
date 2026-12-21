<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hosting extends Model
{
    protected $fillable = [
        'company_id','name','description','username',
        'password','link','start_date','end_date',
        'status','created_at','updated_at'
    ];
}
