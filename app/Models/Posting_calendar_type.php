<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posting_calendar_type extends Model
{
    protected $fillable = [
        'company_id','name','description',
        'status','created_at','updated_at'
    ];
}
