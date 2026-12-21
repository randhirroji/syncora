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

class ResetPasswordController extends Controller
{
    
    public function user(Request $request){
        $data = [];
        $data['remember_token'] = $request->remember_token;
        if($data['remember_token']){
            $data['details'] = User::where('verification_code',$request->remember_token)->first();
            // dd($data);
            if($data['details']){
                $data['email'] = $data['details']->login_email ?? ($data['details']->email ?? '');
            }else{
                $data['email'] = "";
            }
            
        }else{
            $data['details'] = [];
            $data['email'] = "";
        }
            
        return view('reset_password.user',$data);
    }
    
    public function updateUser(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'id' => 'required',
            'password' => 'required',
            'confirm_password' => 'required'
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        if ($request->password !== $request->confirm_password) {
            toastr()->error('Password and confirm password do not match.');
            return back()->withInput()->with('error-message', 'Password and confirm password do not match.');
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input); exit;
        $loginCheck = User::where('verification_code',$request->id)->first();
        
        if ($loginCheck){


            $loginCheck->update(['verification_code'=>"","password"=>md5($request->password)]);

            toastr()->success('Password reset successfully');
            return redirect()->route('user.login');
        }else{
            return back()->withInput()->with('error-message','Invalid email id.');
        }
        //dd($pass);
    }

    public function company(Request $request){
        $data = [];
        $data['remember_token'] = $request->remember_token;
        if($data['remember_token']){
            $data['details'] = Company::where('verification_code',$request->remember_token)->first();
            // dd($data);
            if($data['details']){
                $data['email'] = $data['details']->login_email ?? ($data['details']->email ?? '');
            }else{
                $data['email'] = "";
            }
            
        }else{
            $data['details'] = [];
            $data['email'] = "";
        }
        return view('reset_password.company',$data);
    }
    
    public function updateCompany(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'id' => 'required',
            'password' => 'required',
            'confirm_password' => 'required'
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        if ($request->password !== $request->confirm_password) {
            toastr()->error('Password and confirm password do not match.');
            return back()->withInput()->with('error-message', 'Password and confirm password do not match.');
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input['email']); exit;
        $loginCheck = Company::where('verification_code',$request->id)->first();
        
        if ($loginCheck){

            $loginCheck->update(['verification_code'=>"","password"=>md5($request->password)]);
            
            toastr()->success('Password reset successfully');
            return redirect()->route('company.login');
        }else{
            return back()->withInput()->with('error-message','Invalid email id.');
        }
        //dd($pass);
    }
    
    public function superAdmin(Request $request){
        $data = [];
        $data['remember_token'] = $request->remember_token;
        if($data['remember_token']){
            $data['details'] = Administrator::where('verification_code',$request->remember_token)->first();
            // dd($data);
            if($data['details']){
                $data['email'] = $data['details']->login_email ?? ($data['details']->email ?? '');
            }else{
                $data['email'] = "";
            }
            
        }else{
            $data['details'] = [];
            $data['email'] = "";
        }
        return view('reset_password.super_admin',$data);
    }
    
    public function updateSuperAdmin(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'id' => 'required',
            'password' => 'required',
            'confirm_password' => 'required'
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        if ($request->password !== $request->confirm_password) {
            toastr()->error('Password and confirm password do not match.');
            return back()->withInput()->with('error-message', 'Password and confirm password do not match.');
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input['email']); exit;
        $loginCheck = Administrator::where('verification_code',$request->id)->first();
        
        //dd($pass);
        if ($loginCheck){

            $loginCheck->update(['verification_code'=>"","password"=>md5($request->password)]);
            
            toastr()->success('Password reset successfully');
            return redirect()->route('super_admin.login');
        }else{
            return back()->withInput()->with('error-message','Invalid email id.');
        }
        //dd($pass);
    }
    
}
