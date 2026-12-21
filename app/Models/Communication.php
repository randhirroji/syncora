<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    protected $fillable = [
        'company_id','user_id','project_id','date',
        'communication_type_id','description','flag',
        'status','created_at','updated_at'
    ];
}
