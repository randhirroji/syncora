<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client_time_sheet extends Model
{
    protected $fillable = [
        'company_id','client_id','project_id','csv_file',
        'status','created_at','updated_at'
    ];
}
