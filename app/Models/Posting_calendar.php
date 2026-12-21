<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posting_calendar extends Model
{
    protected $fillable = [
        'company_id','posting_calendar_type_id','post_date','post_day',
        'content_category','topic','post','creative_asset',
        'graphic_links','graphic_approved','cta','hashtags','posting_time','notes',
        'posting_status','contract_for','remaining','client_id',
        'status','created_at','updated_at'
    ];
}
