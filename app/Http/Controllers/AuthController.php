<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Administrator;
use App\Models\User;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Company_communication;
use App\Models\User_location;
use App\Models\User_account;
use App\Models\User_technology;
use App\Models\User_asset;
use App\Models\User_communication;
use App\Models\Setting;

use DB;

class AuthController extends Controller
{
    public function index(){
        return view('login/user');
    }

    public function dologin(Request $request){
        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // dd($input);
        $loginCheck = User::where(
            [
                'email'=> $input['email'],
                'password'=> md5($input['password'])
            ])->first();

        // dd($loginCheck);
        if ($loginCheck){

            $latitude = $request->latitude;
            $longitude = $request->longitude;
            $accuracy = $request->accuracy;

            $user_location = User_location::select('*', DB::raw("(
                    6371 * acos(
                        cos(radians($latitude)) *
                        cos(radians(latitude)) *
                        cos(radians(longitude) - radians($longitude)) +
                        sin(radians($latitude)) *
                        sin(radians(latitude))
                    )
                ) AS distance"))
                ->where('user_id',$loginCheck['id'])
                ->having('distance', '<', 5)
                ->orderBy('distance')
                ->first();

            if($user_location){
                session()->put('pmz_user_latitude',"");
                session()->put('pmz_user_longitude',"");
                session()->put('pmz_user_accuracy',"");
            }else{
                session()->put('pmz_user_latitude',$latitude);
                session()->put('pmz_user_longitude',$longitude);
                session()->put('pmz_user_accuracy',$accuracy);
            }

            $setting_details = Setting::where('key_name','software_name')->first();

            session()->put('pmz_user_id',$loginCheck['id']);
            session()->put('pmz_user_title',$loginCheck['title']);
            session()->put('pmz_user_first_name',$loginCheck['first_name']);
            session()->put('pmz_user_middle_name',$loginCheck['middle_name']);
            session()->put('pmz_user_last_name',$loginCheck['last_name']);
            session()->put('pmz_user_email',$loginCheck['email']);
            session()->put('pmz_user_company_id',$loginCheck['company_id']);
            session()->put('pmz_user_branch_id',$loginCheck['branch_id']);
            session()->put('pmz_user_is_update',$loginCheck['is_update']);
            session()->put('pmz_user_is_verified',$loginCheck['is_verified']);
            session()->put('pmz_user_type','user');
            session()->put('pmz_softwate_name', optional($setting_details)->value ?? 'Syncora');

            if($loginCheck['is_update'] == 1 && $loginCheck['is_verified'] == 1){
                toastr()->success('You have successfully logged in.');
                return redirect()->route('dashboard.user');
            }else if($loginCheck['is_update'] == 1 && $loginCheck['is_verified'] == 0){

                $communication_count = User_communication::where('user_id',$loginCheck['id'])->count();
                if($communication_count > 0){
                    toastr()->success('You have successfully logged in.');
                    return redirect()->route('user.communication');
                }else{
                    // toastr()->error('Not Approved');
                    return back()->withInput()->with('type',2);
                }
            }else{
                $user_account = User_account::where('user_id',$loginCheck['id'])->count();
                $user_asset = User_asset::where('user_id',$loginCheck['id'])->count();
                $user_technology = User_technology::where('user_id',$loginCheck['id'])->count();
                $user_location = User_location::where('user_id',$loginCheck['id'])->count();
                
                toastr()->success('Complete profile first');
                return redirect()->route('user.terms_and_condition');

                // if(!$loginCheck['dob']){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.personal');
                // }else if(!$loginCheck['adhar_card']){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.verification');
                // }else if(!$user_location){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.location');
                // }else if($user_account == 0){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.bank');
                // }else if($user_asset == 0){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.asset');
                // }else if($user_technology == 0){
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.technology');
                // }else{
                //     toastr()->success('Complete profile first');
                //     return redirect()->route('user.communication');
                // }
            }

            // if($loginCheck['is_update'] == 1 ){
            //     toastr()->success('You have successfully logged in.');
            //     return redirect()->route('dashboard.user');
            // }else if($loginCheck['is_verified'] == 1){
            //     toastr()->success('You have successfully logged in.');
            //     return redirect()->route('dashboard.user');
            // }else{
                
            // }
            
        }else{
            return back()->withInput()->with('type',1);
            // return back()->withInput()->with('error-message','Incorrect login credentials!');
        }
    }

    public function indexTest(Request $request){
        //  user-test?randhir=1234567890
        if($request->randhir == '1234567890'){
            return view('login/user_test');
        }else{
            return redirect()->route('user.login');
        }
        
    }

    public function dologinTest(Request $request){
        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // dd($input);
        $loginCheck = User::where(
            [
                'email'=> $input['email'],
                'password'=> md5($input['password'])
            ])->first();
        if ($loginCheck){
            
            $setting_details = Setting::where('key_name','software_name')->first();
            
            
            session()->put('pmz_user_id',$loginCheck['id']);
            session()->put('pmz_user_title',$loginCheck['title']);
            session()->put('pmz_user_first_name',$loginCheck['first_name']);
            session()->put('pmz_user_middle_name',$loginCheck['middle_name']);
            session()->put('pmz_user_last_name',$loginCheck['last_name']);
            session()->put('pmz_user_email',$loginCheck['email']);
            session()->put('pmz_user_company_id',$loginCheck['company_id']);
            session()->put('pmz_user_branch_id',$loginCheck['branch_id']);
            session()->put('pmz_user_is_update',$loginCheck['is_update']);
            session()->put('pmz_user_is_verified',$loginCheck['is_verified']);
            session()->put('pmz_user_type','user');
            session()->put('pmz_softwate_name', optional($setting_details)->value ?? 'Syncora');

            if($loginCheck['is_update'] == 1){
                toastr()->success('You have successfully logged in.');
                return redirect()->route('dashboard.user');
            }else{
                $user_account = User_account::where('user_id',$loginCheck['id'])->count();
                $user_asset = User_asset::where('user_id',$loginCheck['id'])->count();
                $user_technology = User_technology::where('user_id',$loginCheck['id'])->count();
                
                if(!$loginCheck['dob']){
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.personal');
                }else if(!$loginCheck['adhar_card']){
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.verification');
                }else if($user_account == 0){
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.bank');
                }else if($user_asset == 0){
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.asset');
                }else if($user_technology == 0){
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.technology');
                }else{
                    toastr()->success('Complete profile first');
                    return redirect()->route('user.communication');
                }
            }
            
        }else{
            return back()->withInput()->with('error-message','Incorrect login credentials!');
        }
    }


    public function company(){
        return view('login/company');
    }

    public function company_dologin(Request $request){
        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        $loginCheck = Company::where('email',$request->email)->where('password',md5($request->password))->first();
        if ($loginCheck){

            if($loginCheck['valid_till'] > date('Y-m-d')){

                $setting_details = Setting::where('key_name','software_name')->first();
                session()->put('pmz_user_id',$loginCheck['id']);
                session()->put('pmz_user_first_name',$loginCheck['name']);
                session()->put('pmz_user_last_name','');
                session()->put('pmz_user_email',$loginCheck['email']);
                session()->put('pmz_user_company_id',$loginCheck['id']);
                session()->put('pmz_user_branch_id','');
                session()->put('pmz_user_type','company');
                session()->put('pmz_user_is_update',$loginCheck['is_update']);
                session()->put('pmz_user_is_verified',$loginCheck['is_verified']);
                session()->put('pmz_softwate_name', optional($setting_details)->value ?? 'Syncora');

                
                if($loginCheck['is_update'] == 1 && $loginCheck['is_verified'] == 1){
                    toastr()->success('You have successfully logged in.');
                    return redirect()->route('dashboard.company');
                }else if($loginCheck['is_update'] == 1 && $loginCheck['is_verified'] == 0){
                    $communication_count = Company_communication::where('company_id',$loginCheck['id'])->count();
                    if($communication_count > 0){
                        toastr()->success('You have successfully logged in.');
                        return redirect()->route('company.communication');
                    }else{
                        // toastr()->error('Not Approved');
                        return back()->withInput()->with('type',2);
                    }
                    
                }else{
                    $branch = Branch::where('company_id',$loginCheck['id'])->where('status',1)->count();
                    if(!$loginCheck['date_of_incorporation']){
                        toastr()->success('Complete profile first');
                        return redirect()->route('company.identification');
                    }else if(!$loginCheck['pan_card']){
                        toastr()->success('Complete profile first');
                        return redirect()->route('company.verification');
                    }else if($branch == 0){
                        toastr()->success('Complete profile first');
                        return redirect()->route('company.branch');
                    }else{
                        toastr()->success('Complete profile first');
                        return redirect()->route('company.communication');
                    }
                }

            }else{
                // toastr()->error('Company expired. please contact admin');
                return back()->withInput()->with('type',1);
            }
                
        }else{

            toastr()->error('Incorrect login credentials!');
            return back()->withInput()->with('error-message','Incorrect login credentials!');
        }

    }

    public function super_admin(){
        return view('login/super_admin');
    }

    public function super_admin_dologin(Request $request){
        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        $loginCheck = Administrator::where(
            [
                'login_email'=> $input['email'],
                'password'=> md5($input['password'])
            ])->first();
        // dd($input);
        if ($loginCheck){

            $setting_details = Setting::where('key_name','software_name')->first();
            session()->put('pmz_user_id',$loginCheck['id']);
            session()->put('pmz_user_first_name',$loginCheck['user_name']);
            session()->put('pmz_user_last_name','');
            session()->put('pmz_user_email',$loginCheck['login_email']);
            session()->put('pmz_user_company_id','');
            session()->put('pmz_user_branch_id','');
            session()->put('pmz_user_type','super_admin');
            session()->put('pmz_user_is_update',1);
            session()->put('pmz_user_is_verified',1);
            session()->put('pmz_softwate_name', optional($setting_details)->value ?? 'Syncora');
            toastr()->success('You have successfully logged in.');
            return redirect()->route('dashboard.super');
        }else{
            toastr()->error('Incorrect login credentials!');
            return back()->withInput()->with('error-message','Incorrect login credentials!');
        }

    }

    public function logout(){
        $pmz_user_type = session()->get('pmz_user_type');
        session()->put('pmz_user_id',null);
        session()->put('pmz_user_first_name',null);
        session()->put('pmz_user_last_name',null);
        session()->put('pmz_user_email',null);
        session()->put('pmz_user_company_id',null);
        session()->put('pmz_user_is_update',null);
        session()->put('pmz_user_type',null);
        toastr()->success('You have successfully logged out.');
        if($pmz_user_type == 'company'){
            return redirect()->route('company.login')->with('success-message','You have successfully logged out.');
        }else if($pmz_user_type == "super_admin"){
            return redirect()->route('super_admin.login')->with('success-message','You have successfully logged out.');
        }else{
            return redirect()->route('user.login')->with('success-message','You have successfully logged out.');
        }
        
    }
    
    public function forgotpassword(){
        return view('admin.forgot_password');
    }
    
    public function updateforgotpassword(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input['email']); exit;
        $loginCheck = Admin::where('email',$input['email'])->first();
        
        $pass = rand(111111,1111111111);
        //dd($pass);
        if ($loginCheck){

            toastr()->success('Please check your email');
            return redirect()->route('webadmin.index');
        }else{
            return back()->withInput()->with('error-message','Invalid email id.');
        }
        //dd($pass);
    }
    
}
