<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business_document extends Model
{
    protected $fillable = [
        'company_id','category_ids','title','description','link',
        'status','created_at','updated_at'
    ];
}
