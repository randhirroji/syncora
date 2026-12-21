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
use App\Models\Setting;
use App\Models\User_account;
use App\Models\User_technology;
use App\Models\Business_type;
use App\Models\User_location;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class AdminController extends Controller
{
    public function index(){
        $data = [];
        $data['details'] = Administrator::where('id',session()->get('pmz_user_id'))->first();
        return view('profile.super_admin',$data);
        
    }

    public function updateProfile(Request $request){
        $validatedData = $request->validate([
                            'login_email' => 'required|min:6',
                            'user_name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Administrator::where(
            [
                'id'=> session()->get('pmz_user_id'),
            ])->first();

        if ($loginCheck){
            $loginCheck->update([
                'user_name' => $input['user_name'],
                'login_email' => $input['login_email']
            ]);

            session()->put('pmz_user_first_name',$input['user_name']);
            toastr()->success('Profile successfully changed.');
            return redirect()->route('profile');
        }else{
            toastr()->warning('Current password does not match!');
            return back()->withInput();
        }
    }

    public function changePassword(){
        // dd("ok");
        return view('change_password');
    }

    public function updatePassword(Request $request){
        $validatedData = $request->validate([
                                    'current_password' => 'required',
                                    'password' => 'required'
                                ]);

        $input = $request->all();
        $loginCheck;
        if(session()->get('pmz_user_type') == "super_admin"){
            $loginCheck = Administrator::where('id',session()->get('pmz_user_id'))->where('password',md5($request->current_password))->first();
        }else if(session()->get('pmz_user_type') == "company"){
            $loginCheck = Company::where('id',session()->get('pmz_user_id'))->where('password',md5($request->current_password))->first();
        }else if(session()->get('pmz_user_type') == "user"){
            $loginCheck = User::where('id',session()->get('pmz_user_id'))->where('password',md5($request->current_password))->first();
        }

        if($loginCheck){
            $loginCheck->update(["password"=>md5($request->password)]);
            toastr()->success('Password successfully changed.');
            return redirect()->route('change_password');
        }else{
            toastr()->warning('Current password does not match!');
            return redirect()->route('change_password');
        }
            
    }

    public function setting(Request $request){
        $data = [];
        $data['total'] = Setting::count();
        $data['thisMonth'] = Setting::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['thisYear'] = Setting::whereYear('created_at', date('Y'))->count();
        $data['lastEntry'] = Setting::orderBy('created_at', 'DESC')->first();

        $query = Setting::query();
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['name', 'key_name', 'value'], $request);

        $data['list'] = $query->orderBy('id', 'ASC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        return view('admin.setting',$data);
    }

    public function editSetting(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Setting::where(
            [
                'id'=> $input['id']
            ])->first();
        return view('admin.edit_setting',$data);
    }

    public function updateSetting(Request $request){
        $validatedData = $request->validate([
                                    'name' => 'required',
                                    'value' => 'required',
                                ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = Setting::where(
            [
                'id'=> $request->id
            ])->first();

        if ($loginCheck){
            $loginCheck->update([
                'name' => $request->name,
                'value' => $request->value
            ]);

            session()->put('pmz_softwate_name',$request->value);
            
            toastr()->success('Setting successfully changed.');
            return redirect()->route('setting');
        }else{
            toastr()->warning('Setting does not change!');
            return back()->withInput();
        }
    }
    
}
