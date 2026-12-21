<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name','sortname','phonecode','status','created_at','updated_at'
    ];
}
