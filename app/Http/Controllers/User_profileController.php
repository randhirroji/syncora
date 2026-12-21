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
use App\Models\User_asset;
use App\Models\User_communication;
use App\Models\User_asset_type;
use App\Models\Technology;
use App\Models\Company_bank;
use App\Models\Company_holding_type;
use App\Models\Company_account_type;
use App\Models\User_role_history;
use App\Models\User_user_role_detail;
use App\Models\User_role;
use App\Models\User_role_user_role_type;
use App\Models\Terms_and_condition;
use App\Models\Terms_and_condition_accept;
use App\Models\User_role_accept;
use App\Models\User_role_metric;
use App\Services\PhpMailerService;

class User_profileController extends Controller
{
    public function official(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name','user_types.name as user_type_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->leftJoin('user_types', 'user_types.id', '=', 'users.user_type_id')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        return view('profile.user.official',$data);  
    }

    public function terms_and_condition(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        $data['team_and_condition'] = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->first();
        $data['team_and_condition_accept'] = Terms_and_condition_accept::where('user_id',session()->get('pmz_user_id'))->where('team_and_condition_id',$data['team_and_condition']->id)->first();
        return view('profile.user.terms_and_condition',$data);  
    }

    public function terms_and_condition_accept(Request $request){

        $insertData = [];
        $insertData['team_and_condition_id'] = $request->team_and_condition_id;
        $insertData['user_id'] = session()->get('pmz_user_id');

        Terms_and_condition_accept::create($insertData);

        toastr()->success('Terms and condition accepted successfully.');
        return redirect()->route('user.responsibilities');
    }

    public function responsibilities(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();
        $data['user_details'] = User::where('users.id',session()->get('pmz_user_id'))->first();

        $user_role_id = $data['details']->role_id;
        $user_id = $data['details']->id;

        $data['user_role'] = User_role::where('id',$user_role_id)->first();

        $user_role_user_role_type = User_role_user_role_type::select(['user_role_user_role_types.*','role_categories.name as user_role_type_name'])
                            ->leftJoin('role_categories', 'role_categories.id', '=', 'user_role_user_role_types.user_role_type_id')
                            ->where('user_role_id',$user_role_id)
                            ->orderBy('role_categories.id','ASC')->get();

        $data['user_role_user_role_type'] = [];

        foreach($user_role_user_role_type as $key =>$value){
            // dd($value);
            $value->responsibility = User_user_role_detail::select(['role_responsibilities.id','role_responsibilities.name','role_responsibilities.description','user_user_role_details.percentage'])
                            ->leftJoin('user_role_responsibilities', 'user_role_responsibilities.id', '=', 'user_user_role_details.user_role_type_id')
                            ->leftJoin('role_responsibilities', 'role_responsibilities.id', '=', 'user_role_responsibilities.user_role_detail_id')
                            ->where('role_responsibilities.user_role_type_id',$value->user_role_type_id)
                            ->where('user_user_role_details.user_id',$user_id)
                            ->get();
            if(count($value->responsibility)){
                array_push($data['user_role_user_role_type'],$value);
            }

            // dd($data['user_role_user_role_type'][$key]->responsibility);
        }

        $data['user_role_metric'] = User_role_metric::select(['user_role_metrics.*','role_metrics.name'])
                                        ->leftJoin('role_metrics', 'role_metrics.id', '=', 'user_role_metrics.role_metric_id')
                                        ->where('user_id',session()->get('pmz_user_id'))
                                        ->get();
                                        
        // dd($data['user_role_user_role_type']);
        $data['user_role_accept'] = User_role_accept::where('user_id',session()->get('pmz_user_id'))->where('user_role_id',$user_role_id)->first();
        return view('profile.user.responsibilities',$data);  
    }

    public function role_accept(Request $request){

        $insertData = [];
        $insertData['user_role_id'] = $request->user_role_id;
        $insertData['user_id'] = session()->get('pmz_user_id');

        User_role_accept::create($insertData);

        toastr()->success('Responsibility accepted successfully.');
        return redirect()->route('user.role');
    }

    public function role(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        
        $data['user_user_role_detail'] = User_role_history::select(['user_role_histories.*','user_roles.name as role_name'])
                            ->leftJoin('user_roles', 'user_roles.id', '=', 'user_role_histories.role_id')
                            ->where('user_id',session()->get('pmz_user_id'))
                            ->get();

        return view('profile.user.role',$data);  
    }

    public function personal(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        $data['country_list'] = Country::where('status',1)->get();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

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

        return view('profile.user.personal',$data);     
    }

    public function checkIsUpdate(){

        $user_id = session()->get('pmz_user_id');

        $loginCheck = User::where('id',$user_id)->first();

        $user_location = User_location::where('user_id',$user_id)->count();

        $user_account = User_account::where('user_id',$user_id)->count();
        $user_asset = User_asset::where('user_id',$user_id)->count();
        $user_technology = User_technology::where('user_id',$user_id)->count();

        if($loginCheck->dob && $loginCheck->adhar_card && $user_location > 0 && $user_account > 0 && $user_asset > 0 && $user_technology > 0){
            $loginCheck->update(['is_update'=>1]);
            session()->put('pmz_user_is_update',1);
        }else{
            $loginCheck->update(['is_update'=>0]);
            session()->put('pmz_user_is_update',0);
        }
        return true;
    } 

    public function updateProfilePersonal(Request $request){

        $validatedData = $request->validate([
                            'dob' => 'required',
                            'email_personal' => 'required',
                            'contact_no' => 'required',
                            'p_postal_address' => 'required'
                        ]);
        $input = $request->all();

        // dd($input);
        $loginCheck = User::where('id',session()->get('pmz_user_id'))->first();

        if ($loginCheck){
            $saveData = [];

            if ($image = $request->file('profile_image')){
                $saveData['profile_image'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/user_images/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['profile_image']);


                $destinationPath = public_path('/uploads/user_images');
                $image->move($destinationPath, $saveData['profile_image']);

                if($loginCheck->profile_image){
                    if (file_exists(public_path('uploads/user_images/'.$loginCheck->profile_image))) {
                        unlink(public_path('uploads/user_images/'.$loginCheck->profile_image));
                    }
                    if (file_exists(public_path('uploads/user_images/thumbnail/'.$loginCheck->profile_image))) {
                        unlink(public_path('uploads/user_images/thumbnail/'.$loginCheck->profile_image));
                    }
                }
            }

            $saveData['dob'] = $request->dob;
            $saveData['email_personal'] = $request->email_personal;
            $saveData['country_id'] = $request->country_id;
            $saveData['contact_no'] = $request->contact_no;
            $saveData['whats_app'] = $request->whats_app;
            $saveData['linkedin'] = $request->linkedin;
            $saveData['p_country'] = $request->p_country;
            $saveData['p_state'] = $request->p_state;
            $saveData['p_city'] = $request->p_city;
            $saveData['p_postal_address'] = $request->p_postal_address;
            $saveData['p_zip'] = $request->p_zip;
            $saveData['p_nearest_landmark'] = $request->p_nearest_landmark;
            // $saveData['is_update'] = 1;

            session()->put('pmz_user_is_update',1);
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
            // dd($saveData);

            $loginCheck->update($saveData);

            $this->checkIsUpdate();

            toastr()->success('Profile successfully changed.');
            return redirect()->route('user.verification');
        }else{
            toastr()->warning('Current password does not match!');
            return back()->withInput();
        }
    }

    public function verification(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        // dd($data['details']);
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        return view('profile.user.verification',$data);        
    }

    public function updateProfileVerification(Request $request){
        $validatedData = $request->validate([
                            'voter_card' => 'required',
                            'adhar_card' => 'required',
                            'pan_card' => 'required',
                            'blood_group_report' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User::where(
            [
                'id'=> session()->get('pmz_user_id'),
            ])->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['voter_card'] = $request->voter_card;
            $saveData['adhar_card'] = $request->adhar_card;
            $saveData['pan_card'] = $request->pan_card;
            $saveData['blood_group_report'] = $request->blood_group_report;
            // $saveData['is_update'] = 1;

            if ($image = $request->file('adhar_card_file')){
                $saveData['adhar_card_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/user_assets');
                $image->move($destinationPath, $saveData['adhar_card_file']);
            }

            if ($image = $request->file('voter_card_file')){
                $saveData['voter_card_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/user_assets');
                $image->move($destinationPath, $saveData['voter_card_file']);
            }

            if ($image = $request->file('pan_card_file')){
                $saveData['pan_card_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/user_assets');
                $image->move($destinationPath, $saveData['pan_card_file']);
            }

            if ($image = $request->file('blood_group_report_file')){
                $saveData['blood_group_report_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/user_assets');
                $image->move($destinationPath, $saveData['blood_group_report_file']);
            }

            if ($image = $request->file('offer_letter_file')){
                $saveData['offer_letter_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/user_assets');
                $image->move($destinationPath, $saveData['offer_letter_file']);
            }

            $loginCheck->update($saveData);

            $this->checkIsUpdate();

            toastr()->success('Profile successfully changed.');
            return redirect()->route('user.asset');
        }else{
            toastr()->warning('Current password does not match!');
            return back()->withInput();
        }
    }
    
    public function bank(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();

        if($data['details']->same_as == 1){
            $country_id = $data['details']->p_country;
        }else{
            $country_id = $data['details']->c_country;
        }
        $data['account_list'] = User_account::select(['user_accounts.*','company_banks.name as bank_name','company_holding_types.name as account_type','company_account_types.name as account_holder_type'])
                    ->leftJoin('company_banks', 'company_banks.id', '=', 'user_accounts.bank_name')
                    ->leftJoin('company_holding_types', 'company_holding_types.id', '=', 'user_accounts.account_type')
                    ->leftJoin('company_account_types', 'company_account_types.id', '=', 'user_accounts.account_holder_type')
                    ->where('user_accounts.user_id',session()->get('pmz_user_id'))->get();
        $data['bank_list'] = Company_bank::where('status',1)->get();
        $data['holding_type_list'] = Company_holding_type::where('status',1)->get();
        $data['account_type_list'] = Company_account_type::where('status',1)->get();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        return view('profile.user.bank',$data);        
    }

    public function updateProfileBank(Request $request){

        $input = $request->all();
        // dd($input);

        $project_version = User_account::where('id',$request->id)->first();
        if($project_version){
            $saveData = [];
            $saveData['bank_name'] = $request->bank_name;
            $saveData['account_type'] = $request->account_type;
            $saveData['account_holder_type'] = $request->account_holder_type;
            $saveData['account_name'] = $request->account_name;
            $saveData['account_number'] = $request->account_number;
            $saveData['ifsc_code'] = $request->ifsc_code;
            $saveData['mmid'] = $request->mmid;

            $project_version->update($saveData);
            toastr()->success('Profile bank updated successfully.');
        }else{
            $saveData = [];
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['bank_name'] = $request->bank_name;
            $saveData['account_type'] = $request->account_type;
            $saveData['account_holder_type'] = $request->account_holder_type;
            $saveData['account_name'] = $request->account_name;
            $saveData['account_number'] = $request->account_number;
            $saveData['ifsc_code'] = $request->ifsc_code;
            $saveData['mmid'] = $request->mmid;

            User_account::create($saveData);

            toastr()->success('Profile bank added successfully.');
        }

        $this->checkIsUpdate();
        return redirect()->route('user.bank');
    }

    public function changeStatusBank(Request $request){
        $id = $request->id;

        $project_version = User_account::where('id',$request->id)->first();

        if($project_version){
            if($project_version->status){
                $project_version->update(["status"=>0]);
            }else{
                $project_version->update(["status"=>1]);
            }
        }

        toastr()->success('Profile bank status change successfully.');

        return redirect()->route('user.bank');
    }
    
    public function asset(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        $data['asset_list'] = User_asset::select(['user_assets.*','user_asset_types.name as asset_type_name'])
                                ->leftJoin('user_asset_types', 'user_asset_types.id', '=', 'user_assets.asset_type_id')
                                ->where('user_assets.user_id',session()->get('pmz_user_id'))->get();

        $data['asset_type_list'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        return view('profile.user.asset',$data);        
    }

    public function updateProfileAsset(Request $request){

        $input = $request->all();
        // dd($input);

        $project_version = User_asset::where('id',$request->id)->first();
        if($project_version){
            $saveData = [];
            $saveData['asset_type_id'] = $request->asset_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['type'] = $request->type;

            $project_version->update($saveData);
            toastr()->success('Profile asset updated successfully.');
        }else{
            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['asset_type_id'] = $request->asset_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['type'] = $request->type;

            User_asset::create($saveData);

            toastr()->success('Profile asset added successfully.');
        }

        $this->checkIsUpdate();
        return redirect()->route('user.asset');
    }

    public function changeStatusAsset(Request $request){
        $id = $request->id;

        $project_version = User_asset::where('id',$request->id)->first();

        if($project_version){
            if($project_version->status){
                $project_version->update(["status"=>0]);
            }else{
                $project_version->update(["status"=>1]);
            }
        }

        toastr()->success('Profile asset status change successfully.');

        return redirect()->route('user.asset');
    }
    
    public function technology(){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        $data['user_technology_list'] = User_technology::select(['user_technologies.*','technologies.name as technology_name'])
                ->leftJoin('technologies', 'technologies.id', '=', 'user_technologies.name')
                ->where('user_technologies.user_id',session()->get('pmz_user_id'))->get();

        $data['technology_list'] = Technology::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        return view('profile.user.technology',$data);        
    }

    public function updateProfileTechnology(Request $request){

        $input = $request->all();
        // dd($input);

        $project_version = User_technology::where('id',$request->technology_id)->first();
        if($project_version){
            $saveData = [];
            $saveData['name'] = $request->technology_name;
            $saveData['rate'] = $request->technology_rate;

            $project_version->update($saveData);
            $this->checkIsUpdate();
            return redirect()->route('user.technology');
            toastr()->success('Profile bank updated successfully.');
        }else{
            $user_technology = User_technology::where('name',$request->technology_name)->where('user_id',session()->get('pmz_user_id'))->first();

            if(!$user_technology){
                $saveData = [];
                $saveData['user_id'] = session()->get('pmz_user_id');
                $saveData['name'] = $request->technology_name;
                $saveData['rate'] = $request->technology_rate;

                User_technology::create($saveData);

                toastr()->success('Profile technology added successfully.');
                $this->checkIsUpdate();
                return redirect()->route('user.technology');
            }else{
                toastr()->error('Profile technology already added.');
                return redirect()->route('user.technology');
            }
        }

        
    }

    public function changeStatusTechnology(Request $request){
        $id = $request->id;

        $project_version = User_technology::where('id',$request->id)->first();

        if($project_version){
            if($project_version->status){
                $project_version->update(["status"=>0]);
            }else{
                $project_version->update(["status"=>1]);
            }
        }

        toastr()->success('Profile bank status change successfully.');

        return redirect()->route('user.technology');
    }
    
    public function location (){

        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        if($data['details']){
            // dd($data['details']);
            $country = Country::where('id',$data['details']->p_country)->first();
            $data['details']->p_country = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->p_state)->first();
            $data['details']->p_state = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->p_city)->first();
            $data['details']->p_city = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->c_country)->first();
            $data['details']->c_country = ($country)?$country->name:'';

            $country = State::where('id',$data['details']->c_state)->first();
            $data['details']->c_state = ($country)?$country->name:'';

            $country = City::where('id',$data['details']->c_city)->first();
            $data['details']->c_city = ($country)?$country->name:'';
            // dd($data['details']);
        }
        $data['location_list'] = User_location::where('user_id',session()->get('pmz_user_id'))->get();
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();
        // dd($data['details']);
        return view('profile.user.location',$data);        
    }

    public function updateProfileLocation(Request $request){

        $input = $request->all();
        // dd($input);

        $project_version = User_location::where('id',$request->location_id)->first();
        if($project_version){
            $is_primary = (isset($request->is_primary))?1:0;

            if($is_primary == 1){

                User_location::where('company_id',session()->get('pmz_user_company_id'))->where('user_id',session()->get('pmz_user_id'))->where('id','!=',$request->location_id)->update(['is_primary'=>0]);
            }

            $saveData = [];
            $saveData['location_name'] = $request->location_name;
            $saveData['is_primary'] = $is_primary;
            // dd($saveData);
            $project_version->update($saveData);
            toastr()->success('Profile location updated successfully.');
        }
        return redirect()->route('user.location');
    }

    public function changeStatusLocation(Request $request){
        $id = $request->id;

        $project_version = User_location::where('id',$request->id)->first();

        // dd($project_version);

        if($project_version){
            if($project_version->is_primary == 1){
                $project_version->update(["is_primary"=>0]);
            }else{
                $project_version->update(["is_primary"=>1]);
            }
        }

        toastr()->success('Profile location status change successfully.');

        return redirect()->route('user.location');
    }

    public function add_location(Request $request){


        $is_primary = (isset($request->is_primary))?1:0;

        if($is_primary == 1){

            User_location::where('company_id',session()->get('pmz_user_company_id'))->where('user_id',session()->get('pmz_user_id'))->update(['is_primary'=>0]);
        }
        $data = [];
        $data['latitude'] = session()->get('pmz_user_latitude');
        $data['longitude'] = session()->get('pmz_user_longitude');
        $data['accuracy'] = session()->get('pmz_user_accuracy');
        $data['user_id'] = session()->get('pmz_user_id');
        $data['company_id'] = session()->get('pmz_user_company_id');
        $data['branch_id'] = session()->get('pmz_user_branch_id');
        $data['device_type'] = "W";
        $data['location_name'] = $request->location_name;
        $data['address'] = $request->address;
        $data['is_primary'] = $is_primary;
        // dd($data);
        User_location::create($data);

        $this->checkIsUpdate();

        session()->forget('pmz_user_latitude');
        session()->forget('pmz_user_longitude');
        session()->forget('pmz_user_accuracy');

        toastr()->success('Location addded successfully.');
        return redirect()->route('dashboard.user');
    }

    public function save_location(Request $request){

        $is_primary = (isset($request->is_primary))?1:0;

        if($is_primary == 1){

            User_location::where('company_id',session()->get('pmz_user_company_id'))->where('user_id',session()->get('pmz_user_id'))->update(['is_primary'=>0]);
        }


        $data = [];
        $data['latitude'] = session()->get('pmz_user_latitude');
        $data['longitude'] = session()->get('pmz_user_longitude');
        $data['accuracy'] = session()->get('pmz_user_accuracy');
        $data['user_id'] = session()->get('pmz_user_id');
        $data['company_id'] = session()->get('pmz_user_company_id');
        $data['branch_id'] = session()->get('pmz_user_branch_id');
        $data['device_type'] = "W";
        $data['location_name'] = $request->location_name;
        $data['address'] = $request->address;
        $data['is_primary'] = $is_primary;


        // dd($data);
        User_location::create($data);

        $this->checkIsUpdate();

        session()->forget('pmz_user_latitude');
        session()->forget('pmz_user_longitude');
        session()->forget('pmz_user_accuracy');

        $communication_count = User_communication::where('user_id',session()->get('pmz_user_id'))->count();

        if($communication_count){
            toastr()->success('Location addded successfully.');
            return redirect()->route('user.communication');
        }else{
            toastr()->success('Location addded successfully.');
            return redirect()->route('user.location');
        }
        
    }

    public function communication(){
        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',session()->get('pmz_user_id'))->first();
        $data['communication_list'] = User_communication::where('user_id',session()->get('pmz_user_id'))->get();
        // dd($data['communication_list']);
        
        $data['communication_count'] = User_communication::where('user_id',session()->get('pmz_user_id'))->count();
        User_communication::where('user_type','company')->where('user_id',session()->get('pmz_user_id'))->update(['is_readed'=>1]);

        return view('profile.user.communication',$data);
        
    }

    public function addCommunication (Request $request){
        
        $data = [];
        $data['company_id'] = $request->company_id;    
        $data['user_id'] = $request->user_id;
        $data['user_type'] = $request->user_type;    
        $data['message'] = $request->message;    

        User_communication::create($data);
        toastr()->success('Message successfully send.');

        if($request->is_notify){
            $details = User::where('id',$data['user_id'])->first();
            $saveData = [];
            $saveData['name'] = $details->title." ".$details->first_name;
            $saveData['email'] = $details->email;
            $body = view('emails.user_is_notify', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Admin Notify', $body);
        }

        if($request->user_type == "user"){
            return redirect()->route('user.communication');
        }else{
            return redirect()->route('employee.view', ['id' => $data['user_id'],'type' => 'communication']);
        }
        
    }
    
}
