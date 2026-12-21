<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Company;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (session()->has('pmz_user_id') && session()->get('pmz_user_id')){

            if(session()->get('pmz_user_is_update') == 1){
                if(session()->get('pmz_user_type') == "user"){
                    return $next($request);
                }else if(session()->get('pmz_user_type') == "company"){
                    $company = Company::where('id', session()->get('pmz_user_id'))->where('valid_till','>=',date('Y-m-d'))->where('status', 1)->first();
                    if($company){
                        return $next($request);
                    }else{
                        return redirect(route('company.login'));
                    }
                }else{
                    return $next($request);
                }
            }else{
                return redirect()->route('profile');
            }
            
        }

        return redirect()->route('login');

    }
}
