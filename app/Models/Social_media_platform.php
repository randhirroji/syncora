<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Social_media_platform extends Model
{
    protected $fillable = [
        'company_id','name','description',
        'status','created_at','updated_at'
    ];
}
