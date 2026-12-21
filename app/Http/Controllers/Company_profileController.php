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
use App\Models\Branch;
use App\Models\Company_communication;
use App\Models\Branch_role;
use App\Models\Company_role;
use App\Models\Company_social_media_platform;
use App\Models\Social_media_platform;
use App\Models\Branch_social_media_platform;
use App\Services\PhpMailerService;

class Company_profileController extends Controller
{
    public function official(){
        $data = [];
        $data['details'] = Company::select(['companies.*','business_types.name as business_type_name','company_roles.name as role_name'])
                                ->leftJoin('business_types', 'companies.business_type_id', '=', 'business_types.id')
                                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                                ->where('companies.id',session()->get('pmz_user_id'))->first();
        if($data['details']){
            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_phonecode = ($country)?$country->phonecode:'';
            
            $country = Country::where('id',$data['details']->alt_country_id)->first();
            $data['details']->alt_country_phonecode = ($country)?$country->phonecode:'';
        }
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        session()->put('pmz_user_is_verified',$data['details']->is_verified);
        return view('profile.company.official',$data);
        
    }

    public function updateCompanyIcon(Request $request){

        $input = $request->all();
        // dd($input);
        $loginCheck = Company::where('id',session()->get('pmz_user_id'))->first();
        if ($loginCheck){
            if ($image = $request->file('logo')){
                $saveData = [];
                $saveData['logo'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/company/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['logo']);


                $destinationPath = public_path('/uploads/company');
                $image->move($destinationPath, $saveData['logo']);

                if($loginCheck->logo){
                    if (file_exists(public_path('uploads/company/'.$loginCheck->logo))) {
                        unlink(public_path('uploads/company/'.$loginCheck->logo));
                    }
                    if (file_exists(public_path('uploads/company/thumbnail/'.$loginCheck->logo))) {
                        unlink(public_path('uploads/company/thumbnail/'.$loginCheck->logo));
                    }
                }
                $loginCheck->update($saveData);
            }
        }
        toastr()->success('Profile successfully changed.');
        return redirect()->route('company.official');
    }

    public function identification(){
        $data = [];
        $data['details'] = Company::select(['companies.*','business_types.name as business_type_name'])
                                ->leftJoin('business_types', 'companies.business_type_id', '=', 'business_types.id')
                                ->where('companies.id',session()->get('pmz_user_id'))->first();
        $data['business_type'] = Business_type::where('status',1)->get();

        $data['country_list'] = Country::where('status',1)->get();

        if($data['details']->p_country){
            $data['state_list'] = State::where('country_id',$data['details']->p_country)->where('status',1)->get();
        }else{
            $data['state_list'] = [];
        }

        if($data['details']->p_state){
            $data['city_list'] = City::where('state_id',$data['details']->p_state)->where('status',1)->get();
        }else{
            $data['city_list'] = [];
        }

        if($data['details']->c_country){
            $data['c_state_list'] = State::where('country_id',$data['details']->c_country)->where('status',1)->get();
        }else{
            $data['c_state_list'] = [];
        }

        if($data['details']->c_state){
            $data['c_city_list'] = City::where('state_id',$data['details']->c_state)->where('status',1)->get();
        }else{
            $data['c_city_list'] = [];
        }
        session()->put('pmz_user_is_verified',$data['details']->is_verified);
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        if($data['details']){
            $country = Country::where('id',$data['details']->p_country)->first();
            $data['details']->p_country_name = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->p_state)->first();
            $data['details']->p_state_name = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->p_city)->first();
            $data['details']->p_city_name = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->c_country)->first();
            $data['details']->c_country_name = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->c_state)->first();
            $data['details']->c_state_name = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->c_city)->first();
            $data['details']->c_city_name = ($country)?$country->name:'';
        }
        $data['social_media_list'] = Social_media_platform::where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })->where('status',1)->get();
        $data['branch_social_media_platform'] = Company_social_media_platform::where('company_id',session()->get('pmz_user_id'))->get();
        // dd($data['details']);

        return view('profile.company.identification',$data);
        
    }

    public function checkIsUpdate(){

        $user_id = session()->get('pmz_user_id');

        $loginCheck = Company::where('id',$user_id)->first();
        $branch = Branch::where('company_id',session()->get('pmz_user_company_id'))->count();

        if($loginCheck->date_of_incorporation && $loginCheck->pan_card && $branch > 0){
            $loginCheck->update(['is_update'=>1]);
            session()->put('pmz_user_is_update',1);
        }else{
            $loginCheck->update(['is_update'=>0]);
            session()->put('pmz_user_is_update',0);
        }
        return true;
    } 

    public function updateCompanyProfileIdentification (Request $request){

        $input = $request->all();
        // dd($input);
        $loginCheck = Company::where('id',session()->get('pmz_user_id'))->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['date_of_incorporation'] = $request->date_of_incorporation;
            $saveData['business_type_id'] = $request->business_type_id;
            $saveData['website'] = $request->website;
            $saveData['number_of_employees'] = $request->number_of_employees;
            $saveData['industry'] = $request->industry;
            $saveData['p_country'] = $request->p_country;
            $saveData['p_state'] = $request->p_state;
            $saveData['p_city'] = $request->p_city;
            $saveData['p_postal_address'] = $request->p_postal_address;
            $saveData['p_zip'] = $request->p_zip;
            $saveData['p_nearest_landmark'] = $request->p_nearest_landmark;

            if($request->same_as){
                $saveData['same_as'] = 1;
                $saveData['c_postal_address'] = "";
                $saveData['c_country'] = null;
                $saveData['c_state'] = null;
                $saveData['c_city'] = null;
                $saveData['c_zip'] = "";
                $saveData['c_nearest_landmark'] = "";
            }else{
                $saveData['same_as'] = 0;
                $saveData['c_postal_address'] = $request->c_postal_address;
                $saveData['c_country'] = $request->c_country;
                $saveData['c_state'] = $request->c_state;
                $saveData['c_city'] = $request->c_city;
                $saveData['c_zip'] = $request->c_zip;
                $saveData['c_nearest_landmark'] = $request->c_nearest_landmark;
            }

            $loginCheck->update($saveData);

            
            $social_media_id = $request->social_media_id;
            $social_media_name = $request->social_media_name;
            $social_media_link = $request->social_media_link;
            // dd($input);
            Company_social_media_platform::where('company_id',session()->get('pmz_user_id'))->delete();
            if($social_media_id){
                // dd($social_media_id);
                foreach ($social_media_id as $key => $value) {
                    if ($value === null || $value === '') {
                        continue;
                    }
                    $insertData = [];
                    $insertData['company_id'] = session()->get('pmz_user_id');
                    $insertData['social_media_platform_id'] = $value;
                    $insertData['platform_name'] = ($value == 'Other') ? ($social_media_name[$key] ?? '') : '';
                    $insertData['link'] = $social_media_link[$key] ?? '';
                    Company_social_media_platform::create($insertData);
                }
                
            }

            $this->checkIsUpdate();

            toastr()->success('Profile successfully changed.');
            return redirect()->route('company.verification');
        }else{
            toastr()->warning('Something wrong');
            return back()->withInput();
        }
    }

    public function verification(){
        $data = [];
        $data['details'] = Company::where('id',session()->get('pmz_user_id'))->first();
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        session()->put('pmz_user_is_verified',$data['details']->is_verified);

        return view('profile.company.verification',$data);
        
    }

    public function updateCompanyProfileVerification (Request $request){
        

        $input = $request->all();
        // dd($input);
        $loginCheck = Company::where('id',session()->get('pmz_user_id'))->first();

        if ($loginCheck){
            $saveData = [];
            if ($image = $request->file('pan_card_file')){
                $saveData['pan_card_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/company_assets');
                $image->move($destinationPath, $saveData['pan_card_file']);
            }

            if ($image = $request->file('gstin_no_file')){
                $saveData['gstin_no_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/company_assets');
                $image->move($destinationPath, $saveData['gstin_no_file']);
            }

            if ($image = $request->file('licence_no_file')){
                $saveData['licence_no_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/company_assets');
                $image->move($destinationPath, $saveData['licence_no_file']);
            }
            $saveData['pan_card'] = $request->pan_card;
            $saveData['gstin_no'] = $request->gstin_no;
            $saveData['licence_no'] = $request->licence_no;
            $loginCheck->update($saveData);

            $this->checkIsUpdate();

            toastr()->success('Profile successfully changed.');
            return redirect()->route('company.branch');
            
            
        }else{
            toastr()->warning('Something wrong');
            return back()->withInput();
        }
    }

    public function branch(){

        $data = [];
        $data['details'] = Company::where('id',session()->get('pmz_user_id'))->first();
        $data['branch_list'] = Branch::where('company_id',session()->get('pmz_user_id'))->get();
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        session()->put('pmz_user_is_verified',$data['details']->is_verified);
        return view('profile.company.branch',$data);        
    }

    
    public function branch_add(){
        $data = [];
        $data['branch_role_list'] = Company_role::where('status',1)
                ->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })
                ->get();

        // dd($data);
        $data['company_details'] = Company::where('id',session()->get('pmz_user_company_id'))->first();
        $data['country_list'] = Country::where('status',1)->get();
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        $data['social_media_list'] = Social_media_platform::where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })->where('status',1)->get();
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        $data['state_list'] = [];
        $data['city_list'] = [];
        return view('profile.company.add_branch',$data);
    }

    public function branch_save(Request $request){
        $validatedData = $request->validate([
                            'email' => 'required'
                        ]);
        $loginCheck = Branch::where('email',$request->email)->where('company_id', session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['valid_till'] = $request->valid_till;
            $saveData['person_title'] = $request->person_title;
            $saveData['person_first_name'] = $request->person_first_name;
            $saveData['person_middle_name'] = $request->person_middle_name;
            $saveData['person_last_name'] = $request->person_last_name;
            $saveData['person_role'] = $request->person_role;
            $saveData['email'] = $request->email;
            $saveData['alt_email'] = $request->alt_email;
            $saveData['country_id'] = $request->country_id;
            $saveData['contact'] = $request->contact;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_contact'] = $request->alt_contact;
            // $saveData['facebook_link'] = $request->facebook_link;
            // $saveData['linkedin_link'] = $request->linkedin_link;
            // $saveData['twitter_link'] = $request->twitter_link;
            // $saveData['website'] = $request->website;
            $saveData['p_postal_address'] = $request->p_postal_address;
            $saveData['p_country'] = $request->p_country;
            $saveData['p_state'] = $request->p_state;
            $saveData['p_city'] = $request->p_city;
            $saveData['p_zip'] = $request->p_zip;
            $saveData['p_nearest_landmark'] = $request->p_nearest_landmark;
            $saveData['status'] = 1;

            if($request->same_as){
                $saveData['same_as'] = 1;
                $saveData['c_postal_address'] = "";
                $saveData['c_country'] = "";
                $saveData['c_state'] = "";
                $saveData['c_city'] = "";
                $saveData['c_zip'] = "";
                $saveData['c_nearest_landmark'] = "";
            }else{
                $saveData['same_as'] = 0;
                $saveData['c_postal_address'] = $request->c_postal_address;
                $saveData['c_country'] = $request->c_country;
                $saveData['c_state'] = $request->c_state;
                $saveData['c_city'] = $request->c_city;
                $saveData['c_zip'] = $request->c_zip;
                $saveData['c_nearest_landmark'] = $request->c_nearest_landmark;
            }

            $branch = Branch::create($saveData);

            $social_media_id = $request->social_media_id;
            $social_media_name = $request->social_media_name ?? [];
            $social_media_link = $request->social_media_link ?? [];
            if($branch && is_array($social_media_id)){
                foreach ($social_media_id as $key => $value) {
                    if ($value === null || $value === '') {
                        continue;
                    }
                    Branch_social_media_platform::create([
                        'branch_id' => $branch->id,
                        'social_media_platform_id' => $value,
                        'platform_name' => $value == 'Other' ? ($social_media_name[$key] ?? null) : null,
                        'link' => $social_media_link[$key] ?? null,
                    ]);
                }
            }

            $loginCheck = Company::where('id',session()->get('pmz_user_company_id'))->first();

            if(!$loginCheck['date_of_incorporation']){
                toastr()->success('Complete profile first');
                return redirect()->route('company.identification');
            }else if(!$loginCheck['pan_card']){
                toastr()->success('Complete profile first');
                return redirect()->route('company.verification');
            }else{
                $loginCheck->update(['is_update'=>1]);
                session()->put('pmz_user_is_update',1);
                toastr()->success('Branch added successfully.');
                return redirect()->route('company.branch');
            }
        
            
        }else{
            toastr()->warning('Branch already exist');
            return back()->withInput();
        }
    }

    public function branch_edit(Request $request){
        $data = [];
        $data['details'] = Branch::select(['branches.*','company_roles.name as person_role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'branches.person_role')->where('branches.id',$request->id)->first();
        $data['branch_role_list'] = Company_role::where('status',1)
                ->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })
                ->get();
        $data['company_list'] = Company::where('status',1)->get();
        $data['company_details'] = Company::where('id',session()->get('pmz_user_company_id'))->first();
        $data['country_list'] = Country::where('status',1)->get();

        if($data['details']->p_country){
            $data['state_list'] = State::where('country_id',$data['details']->p_country)->where('status',1)->get();
        }else{
            $data['state_list'] = [];
        }

        if($data['details']->p_state){
            $data['city_list'] = City::where('state_id',$data['details']->p_state)->where('status',1)->get();
        }else{
            $data['city_list'] = [];
        }

        if($data['details']->c_country){
            $data['c_state_list'] = State::where('country_id',$data['details']->c_country)->where('status',1)->get();
        }else{
            $data['c_state_list'] = [];
        }

        if($data['details']->c_state){
            $data['c_city_list'] = City::where('state_id',$data['details']->c_state)->where('status',1)->get();
        }else{
            $data['c_city_list'] = [];
        }
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();
        $data['social_media_list'] = Social_media_platform::where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })->where('status',1)->get();
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        $data['branch_social_media_platform'] = Branch_social_media_platform::where('branch_id',$request->id)->get();
        if($data['details']){
            $country = Country::where('id',$data['details']->p_country)->first();
            $data['details']->p_country_name = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->p_state)->first();
            $data['details']->p_state_name = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->p_city)->first();
            $data['details']->p_city_name = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->c_country)->first();
            $data['details']->c_country_name = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->c_state)->first();
            $data['details']->c_state_name = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->c_city)->first();
            $data['details']->c_city_name = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_name = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->alt_country_id)->first();
            $data['details']->alt_country_name = ($country)?$country->name:'';
        }

        return view('profile.company.edit_branch',$data);
    }

    public function branch_update(Request $request){
        $validatedData = $request->validate([
                            'email' => 'required'
                        ]);

        $input = $request->all();

        // dd($input);
        $loginCheck = Branch::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['valid_till'] = $request->valid_till;
            $saveData['person_title'] = $request->person_title;
            $saveData['person_first_name'] = $request->person_first_name;
            $saveData['person_middle_name'] = $request->person_middle_name;
            $saveData['person_last_name'] = $request->person_last_name;
            $saveData['person_role'] = $request->person_role;
            $saveData['email'] = $request->email;
            $saveData['alt_email'] = $request->alt_email;
            $saveData['country_id'] = $request->country_id;
            $saveData['contact'] = $request->contact;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_contact'] = $request->alt_contact;
            $saveData['facebook_link'] = $request->facebook_link;
            $saveData['linkedin_link'] = $request->linkedin_link;
            $saveData['twitter_link'] = $request->twitter_link;
            $saveData['website'] = $request->website;
            $saveData['p_postal_address'] = $request->p_postal_address;
            $saveData['p_country'] = $request->p_country;
            $saveData['p_state'] = $request->p_state;
            $saveData['p_city'] = $request->p_city;
            $saveData['p_zip'] = $request->p_zip;
            $saveData['p_nearest_landmark'] = $request->p_nearest_landmark;
            $saveData['status'] = $request->status;

            if($request->same_as){
                $saveData['same_as'] = 1;
                $saveData['c_postal_address'] = "";
                $saveData['c_country'] = "";
                $saveData['c_state'] = "";
                $saveData['c_city'] = "";
                $saveData['c_zip'] = "";
                $saveData['c_nearest_landmark'] = "";
            }else{
                $saveData['same_as'] = 0;
                $saveData['c_postal_address'] = $request->c_postal_address;
                $saveData['c_country'] = $request->c_country;
                $saveData['c_state'] = $request->c_state;
                $saveData['c_city'] = $request->c_city;
                $saveData['c_zip'] = $request->c_zip;
                $saveData['c_nearest_landmark'] = $request->c_nearest_landmark;
            }

            $loginCheck->update($saveData);

            $social_media_id = $request->social_media_id;
            $social_media_name = $request->social_media_name ?? [];
            $social_media_link = $request->social_media_link ?? [];
            Branch_social_media_platform::where('branch_id',$request->id)->delete();
            if(is_array($social_media_id)){
                foreach ($social_media_id as $key => $value) {
                    if ($value === null || $value === '') {
                        continue;
                    }
                    Branch_social_media_platform::create([
                        'branch_id' => $request->id,
                        'social_media_platform_id' => $value,
                        'platform_name' => $value == 'Other' ? ($social_media_name[$key] ?? null) : null,
                        'link' => $social_media_link[$key] ?? null,
                    ]);
                }
            }
            toastr()->success('Branch updated successfully.');
            return redirect()->route('company.branch');
        }else{
            toastr()->warning('Branch already exist');
            return back()->withInput();
        }
    }

    public function changeStatusBranch(Request $request){
        $id = $request->id;

        $project_version = User_account::where('id',$request->id)->first();

        if($project_version){
            if($project_version->status){
                $project_version->update(["status"=>0]);
            }else{
                $project_version->update(["status"=>1]);
            }
        }

        toastr()->success('Profile branch status change successfully.');

        return redirect()->route('company.branch');
    }

    public function communication(){
        $data = [];
        $data['details'] = Company::where('id',session()->get('pmz_user_id'))->first();
        $data['communication_list'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->get();
        $data['communication_count'] = Company_communication::where('company_id',session()->get('pmz_user_id'))->count();

        Company_communication::where('user_type','superadmin')->where('company_id',session()->get('pmz_user_id'))->update(['is_readed'=>1]);

        session()->put('pmz_user_is_verified',$data['details']->is_verified);

        return view('profile.company.communication',$data);
        
    }

    public function addCommunication (Request $request){
        
        $data = [];
        $data['company_id'] = $request->company_id;    
        $data['user_type'] = $request->user_type;    
        $data['message'] = $request->message;    

        Company_communication::create($data);
        toastr()->success('Message successfully send.');

        if($request->is_notify){
            $details = Company::where('id',$data['company_id'])->first();
            $saveData = [];
            $saveData['name'] = $details->name;
            $saveData['email'] = $details->email;
            $body = view('emails.company_is_notify', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Admin Notify', $body);
        }
        if($request->user_type == "company"){
            return redirect()->route('company.communication');
        }else{
            return redirect()->route('companies.view', ['id' => $data['company_id'],'type' => 'communication']);
        }
        
    }

    
}
