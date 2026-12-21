<?php

namespace App\Http\Middleware;
use Session;


use App\Models\User;
use App\Models\Company;
use Closure;

class VerifyMembership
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

            if(session()->get('pmz_user_type') == "user"){
                return $next($request);
            }else if(session()->get('pmz_user_type') == "company"){
                // $company = Company::where('id', session()->get('pmz_user_id'))->where('valid_till','>=',date('Y-m-d'))->where('status', 1)->first();
                // if($company){
                //     return $next($request);
                // }else{
                //     return redirect(route('company.login'));
                // }
                return $next($request);
            }else{
                return $next($request);
            }
        }
        return redirect()->route('login');
    }
}
