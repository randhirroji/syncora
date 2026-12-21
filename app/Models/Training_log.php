<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training_log extends Model
{
    protected $fillable = [
        'training_id','user_id','title','description',
        'status','created_at','updated_at'
    ];
}
