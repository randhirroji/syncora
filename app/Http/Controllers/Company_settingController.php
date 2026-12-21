<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_setting;
use App\Models\Company;

class Company_settingController extends Controller
{

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $details = Company_setting::where('company_id',session()->get('pmz_user_company_id'))->first();

        if($details){
            $data['company_id'] = $details->company_id;
            $data['financial_year_id'] = $details->financial_year_id;
            $data['is_sunday_off'] = $details->is_sunday_off;
            $data['is_monday_off'] = $details->is_monday_off;
            $data['is_tuesday_off'] = $details->is_tuesday_off;
            $data['is_wednesday_off'] = $details->is_wednesday_off;
            $data['is_thursday_off'] = $details->is_thursday_off;
            $data['is_friday_off'] = $details->is_friday_off;
            $data['is_saturday_off'] = $details->is_saturday_off;
            $data['casual_leave'] = $details->casual_leave;
            $data['sick_leave'] = $details->sick_leave;
            $data['work_hour'] = $details->work_hour;
            $data['lunch_start_time'] = $details->lunch_start_time;
            $data['lunch_end_time'] = $details->lunch_end_time;
            $data['tea_start_time'] = $details->tea_start_time;
            $data['tea_end_time'] = $details->tea_end_time;
        }else{
            $data['company_id'] = "";
            $data['financial_year_id'] = "";
            $data['is_sunday_off'] = "";
            $data['is_monday_off'] = "";
            $data['is_tuesday_off'] = "";
            $data['is_wednesday_off'] = "";
            $data['is_thursday_off'] = "";
            $data['is_friday_off'] = "";
            $data['is_saturday_off'] = "";
            $data['casual_leave'] = "";
            $data['sick_leave'] = "";
            $data['work_hour'] = "";
            $data['lunch_start_time'] = "";
            $data['lunch_end_time'] = "";
            $data['tea_start_time'] = "";
            $data['tea_end_time'] = "";

        }

        return view('company_setting.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                                    'casual_leave' => 'required',
                                    'sick_leave' => 'required',
                                    'work_hour' => 'required',
                                ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = Company_setting::where('company_id',session()->get('pmz_user_company_id'))->first();

        if ($loginCheck){
            $data = [];

            if($request->is_sunday_off){
                $data['is_sunday_off'] = 1;
            }else{
                $data['is_sunday_off'] = 0;
            }
            
            if($request->is_monday_off){
                $data['is_monday_off'] = 1;
            }else{
                $data['is_monday_off'] = 0;
            }
            
            if($request->is_tuesday_off){
                $data['is_tuesday_off'] = 1;
            }else{
                $data['is_tuesday_off'] = 0;
            }
            
            if($request->is_wednesday_off){
                $data['is_wednesday_off'] = 1;
            }else{
                $data['is_wednesday_off'] = 0;
            }
            
            if($request->is_thursday_off){
                $data['is_thursday_off'] = 1;
            }else{
                $data['is_thursday_off'] = 0;
            }
            
            if($request->is_friday_off){
                $data['is_friday_off'] = 1;
            }else{
                $data['is_friday_off'] = 0;
            }
            
            if($request->is_saturday_off){
                $data['is_saturday_off'] = 1;
            }else{
                $data['is_saturday_off'] = 0;
            }
            
            $data['casual_leave'] = $request->casual_leave;
            $data['sick_leave'] = $request->sick_leave;
            $data['work_hour'] = $request->work_hour;
            $data['lunch_start_time'] = $request->lunch_start_time;
            $data['lunch_end_time'] = $request->lunch_end_time;
            $data['tea_start_time'] = $request->tea_start_time;
            $data['tea_end_time'] = $request->tea_end_time;
            $loginCheck->update($data);
        }else{
            $data = [];
            $data['company_id'] = session()->get('pmz_user_company_id');

            if($request->is_sunday_off){
                $data['is_sunday_off'] = 1;
            }
            
            if($request->is_monday_off){
                $data['is_monday_off'] = 1;
            }
            
            if($request->is_tuesday_off){
                $data['is_tuesday_off'] = 1;
            }
            
            if($request->is_wednesday_off){
                $data['is_wednesday_off'] = 1;
            }
            
            if($request->is_thursday_off){
                $data['is_thursday_off'] = 1;
            }
            
            if($request->is_friday_off){
                $data['is_friday_off'] = 1;
            }
            
            if($request->is_saturday_off){
                $data['is_saturday_off'] = 1;
            }
            
            $data['casual_leave'] = $request->casual_leave;
            $data['sick_leave'] = $request->sick_leave;
            $data['work_hour'] = $request->work_hour;
            $data['lunch_start_time'] = $request->lunch_start_time;
            $data['lunch_end_time'] = $request->lunch_end_time;
            $data['tea_start_time'] = $request->tea_start_time;
            $data['tea_end_time'] = $request->tea_end_time;

            Company_setting::create($data);

        }

        toastr()->success('Setting successfully changed.');
        return redirect()->route('leave_setting');
    }
    
}
