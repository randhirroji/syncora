<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Email_content extends Model
{
    protected $fillable = [
        'name','key_name','description',
        'status','created_at','updated_at'
    ];
}
