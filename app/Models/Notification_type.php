<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification_type extends Model
{
    protected $fillable = [
        'name','description','key_name',
        'status','created_at','updated_at'
    ];
}
