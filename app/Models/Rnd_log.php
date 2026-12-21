<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rnd_log extends Model
{
    protected $fillable = [
        'company_id','rnd_id','user_id','title',
        'description','link',
        'status','created_at','updated_at'
    ];
}
