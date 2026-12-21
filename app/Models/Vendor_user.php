<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor_user extends Model
{
    protected $fillable = [
        'vendor_id','user_id','status','created_at','updated_at'
    ];
}
