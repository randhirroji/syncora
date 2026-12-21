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
use App\Models\Email_footer;

use App\Services\PhpMailerService;

class ForgotPasswordController extends Controller
{
    
    public function user(){
        return view('forgot_password.user');
    }
    
    public function updateUser(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input); exit;
        $loginCheck = User::where('email',$request->email)->first();
        
        if ($loginCheck){

            $verification_code = md5(uniqid().$request->email);

            $loginCheck->update(['verification_code'=>$verification_code]);
            $saveData = [];
            $saveData['name'] = $loginCheck->first_name." ".$loginCheck->last_name;
            $saveData['verification_code'] = $loginCheck->verification_code;
            $saveData['email_content'] = Email_footer::first();
            $body = view('emails.user_forgot_password', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($loginCheck->email, 'Forgot Password', $body);

            toastr()->success('Please check your email');
            return redirect()->route('user.forgot_password');
        }else{
            toastr()->error('Account do not exists. Register to access the platform.');
            return redirect()->route('user.forgot_password');
        }
        //dd($pass);
    }

    public function company(){
        return view('forgot_password.company');
    }
    
    public function updateCompany(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input['email']); exit;
        $loginCheck = Company::where('email',$request->email)->first();
        
        if ($loginCheck){

            $verification_code = md5(uniqid().$request->email);

            $loginCheck->update(['verification_code'=>$verification_code]);
            $saveData = [];
            $saveData['name'] = $loginCheck->name;
            $saveData['verification_code'] = $loginCheck->verification_code;
            $saveData['email_content'] = Email_footer::first();
            $body = view('emails.company_forgot_password', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($loginCheck->email, 'Forgot Password', $body);

            toastr()->success('Please check your email');
            return redirect()->route('company.forgot_password');
        }else{
            toastr()->error('Account do not exists. Register to access the platform.');
            return redirect()->route('company.forgot_password');
        }
        //dd($pass);
    }
    
    public function superAdmin(){
        return view('forgot_password.super_admin');
    }
    
    public function updateSuperAdmin(Request $request){

        $validatedData =  Validator::make($request->all(),[
            'email' => 'required|email',
        ]);

        if ($validatedData->fails())
        {
            return redirect()->back()->withInput();
        }

        $input = $request->all();
        // echo "<pre>"; print_r($input['email']); exit;
        $loginCheck = Administrator::where('login_email',$input['email'])->first();
        
        //dd($pass);
        if ($loginCheck){

            $verification_code = md5(uniqid().$request->email);

            $loginCheck->update(['verification_code'=>$verification_code]);
            $saveData = [];
            $saveData['name'] = $loginCheck->user_name;
            $saveData['verification_code'] = $loginCheck->verification_code;
            $body = view('emails.super_admin_forgot_password', $saveData)->render();
            $mailer = new PhpMailerService();
            $adminEmail = $loginCheck->login_email ?? $input['email'];
            $sent = $mailer->sendMail($adminEmail, 'Forgot Password', $body);

            toastr()->success('Please check your email');
            return redirect()->route('super_admin.forgot_password');
        }else{
            toastr()->error('Account do not exists. Register to access the platform.');
            return redirect()->route('super_admin.forgot_password');
        }
        //dd($pass);
    }
    
}
