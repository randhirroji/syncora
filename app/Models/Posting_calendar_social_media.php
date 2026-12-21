<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posting_calendar_social_media extends Model
{
    protected $fillable = [
        'posting_calendar_id','social_media_platform_id','link',
        'status','created_at','updated_at'
    ];
}
