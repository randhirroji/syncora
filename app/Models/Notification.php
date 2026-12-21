<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'company_id','name','description','notification_type_id',
        'cron_type','cron_data','cron_value',
        'status','created_at','updated_at'
    ];
}
