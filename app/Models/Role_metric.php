<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role_metric extends Model
{
    protected $fillable = [
        'company_id','role_responsibility_id',
        'name','status','created_at','updated_at'
    ];
}
