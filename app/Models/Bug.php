<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bug extends Model
{
    protected $fillable = [
        'company_id','user_id','title','description','link',
        'status','created_at','updated_at'
    ];
}
