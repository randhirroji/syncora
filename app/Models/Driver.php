<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'driver_name','driver_photo','mobile_number','address','id_proof_type_id','id_number','id_file','dl_number','dl_file','dl_exp_date','status','created_at','updated_at'
    ];
}
