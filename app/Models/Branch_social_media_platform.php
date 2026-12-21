<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch_social_media_platform extends Model
{
    protected $fillable = [
        'branch_id','social_media_platform_id','platform_name','link',
        'status','created_at','updated_at'
    ];
}
