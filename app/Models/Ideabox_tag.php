<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ideabox_tag extends Model
{
    protected $fillable = [
        'company_id','name','status','created_at','updated_at'
    ];
}
