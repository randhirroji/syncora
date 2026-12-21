<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terms_and_condition_accept extends Model
{
    protected $fillable = [
        'team_and_condition_id','user_id',
        'status','created_at','updated_at'
    ];
}
