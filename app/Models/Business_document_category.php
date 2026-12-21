<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business_document_category extends Model
{
    protected $fillable = [
        'company_id','name',
        'status','created_at','updated_at'
    ];
}
