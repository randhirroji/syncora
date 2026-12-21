<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company_social_media_platform extends Model
{
    protected $fillable = [
        'company_id','social_media_platform_id','platform_name','link',
        'status','created_at','updated_at'
    ];
}
