<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_account extends Model
{
    protected $fillable = [
        'user_id','bank_name','account_type',
        'account_holder_type','account_name','account_number',
        'ifsc_code','mmid',
        'status','created_at','updated_at'
    ];

    /**
     * Fetch a user's bank accounts with resolved Bank Name, Account Type, and Account Holding Type labels.
     */
    public static function forUserWithLookups($userId)
    {
        return static::select([
                'user_accounts.id',
                'user_accounts.user_id',
                'user_accounts.account_name',
                'user_accounts.account_number',
                'user_accounts.ifsc_code',
                'user_accounts.mmid',
                'user_accounts.status',
                'user_accounts.created_at',
                'user_accounts.updated_at',
                'company_banks.id as bank_id',
                'company_account_types.id as account_type_id',
                'company_holding_types.id as account_holder_type_id',
            ])
            ->selectRaw('COALESCE(company_banks.name, user_accounts.bank_name) as bank_name')
            ->selectRaw('COALESCE(company_account_types.name, user_accounts.account_type) as account_type')
            ->selectRaw('COALESCE(company_holding_types.name, user_accounts.account_holder_type) as account_holder_type')
            ->leftJoin('company_banks', 'company_banks.id', '=', 'user_accounts.bank_name')
            ->leftJoin('company_account_types', 'company_account_types.id', '=', 'user_accounts.account_type')
            ->leftJoin('company_holding_types', 'company_holding_types.id', '=', 'user_accounts.account_holder_type')
            ->where('user_accounts.user_id', $userId)
            ->get();
    }
}
