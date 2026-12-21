<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role_category extends Model
{
    protected $fillable = [
        'company_id','name','description',
        'status','created_at','updated_at'
    ];
}
