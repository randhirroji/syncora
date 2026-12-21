<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ideabox extends Model
{
    protected $fillable = [
        'company_id','title','description','ideabox_tags','status','created_at','updated_at'
    ];
}
