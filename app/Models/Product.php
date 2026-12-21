<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_id','company_id','name',
        'icon','description',
        'status','created_at','updated_at'
    ];
}
