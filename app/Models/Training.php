<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'company_id','technology_id','title',
        'description','text','is_completed',
        'status','created_at','updated_at'
    ];
}
