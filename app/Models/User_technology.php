<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_technology extends Model
{
    protected $fillable = [
        'user_id','name','rate','status','created_at','updated_at'
    ];

    /**
     * Fetch a user's technologies with resolved technology_name while preserving the raw id in name.
     */
    public static function forUserWithLookups($userId)
    {
        return static::select([
                'user_technologies.*',
                'technologies.name as technology_name',
            ])
            ->leftJoin('technologies', 'technologies.id', '=', 'user_technologies.name')
            ->where('user_technologies.user_id', $userId)
            ->get();
    }
}
