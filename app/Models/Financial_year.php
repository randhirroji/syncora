<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financial_year extends Model
{
    protected $fillable = [
        'company_id','title','description','start_date','end_date','is_default','status','created_at','updated_at'
    ];
}
