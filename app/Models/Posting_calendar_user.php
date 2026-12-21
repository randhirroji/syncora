<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posting_calendar_user extends Model
{
    protected $fillable = [
        'posting_calendar_id','user_id',
        'status','created_at','updated_at'
    ];
}
