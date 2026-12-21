<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Company_role;
use App\Models\Social_media_platform;
use App\Models\Branch_social_media_platform;

class BranchController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $status = $request->input('status', '');
        $status = ($status === null) ? '' : (string) $status;

        $query = Branch::select(['branches.*','countries.name as country_name','countries.currency_name','countries.currency_symbol'])
                            ->leftJoin('countries', 'countries.id', '=', 'branches.country_id')
                            ->where('branches.company_id', $companyId)
                            ->orderBy('branches.created_at','DESC');

        if ($status === '1' || $status === '0') {
            $query->where('branches.status', (int) $status);
        }
        
        $data['country_list'] = Branch::select(['branches.country_id','countries.name as name'])
                ->leftJoin('countries', 'countries.id', '=', 'branches.country_id')
                ->where('branches.company_id', $companyId)
                ->groupBy('branches.country_id', 'countries.name')
                ->get();
        $data['total_count'] = Branch::where('company_id', $companyId)->count();
        $data['active_count'] = Branch::where('company_id', $companyId)->where('status',1)->count();
        $data['recently_added'] = Branch::where('company_id', $companyId)
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count();

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'branches.name',
            'branches.email',
            'branches.person_first_name',
            'branches.person_middle_name',
            'branches.person_last_name',
            'branches.contact',
            'countries.name',
            'countries.currency_name',
        ], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('branch.list',$data);
    }

    public function add(){
        $data = [];
        $company_id = session()->get('pmz_user_company_id');
        $data['branch_role_list'] = Company_role::where('status',1)
                ->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })
                ->get();

        // dd($data);
        $data['company_list'] = Company::where('status',1)->get();
        $data['company_details'] = Company::where('id',session()->get('pmz_user_company_id'))->first();
        $data['country_list'] = Country::where('status',1)->get();
        $data['social_media_list'] = Social_media_platform::where(function ($query) use ($company_id) {
                            $query->where('company_id', $company_id)
                                  ->orWhereNull('company_id');
                        })->where('status',1)->get();
        $data['state_list'] = [];
        $data['city_list'] = [];
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        return view('branch.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'email' => 'required'
                        ]);
        $loginCheck = Branch::where('company_id',session()->get('pmz_user_company_id'))->where('email',$request->email)->first();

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

            $branch = Branch::create($saveData);

            $social_media_id = $request->social_media_id;
            $social_media_name = $request->social_media_name;
            $social_media_link = $request->social_media_link;
            if($branch){
                $insertData = [];
                $insertData['branch_id'] = $branch->id;

                foreach ($social_media_id as $key => $value) {
                    $insertData['social_media_platform_id'] = $value;
                    if($value == 'Other'){
                        $insertData['platform_name'] = $social_media_name[$key];
                    }
                    $insertData['link'] = $social_media_link[$key];
                    Branch_social_media_platform::create($insertData);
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
                return redirect()->route('branch');
            }
        
            
        }else{
            toastr()->warning('Branch already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $company_id = session()->get('pmz_user_company_id');
        $data['details'] = Branch::select(['branches.*','company_roles.name as person_role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'branches.person_role')->where('branches.id',$request->id)->first();
        $data['branch_role_list'] = 
        $data['branch_role_list'] = Company_role::where('status',1)
                ->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })
                ->get();
        $data['company_list'] = Company::where('status',1)->get();
        $data['company_details'] = Company::where('id',session()->get('pmz_user_company_id'))->first();
        $data['country_list'] = Country::where('status',1)->get();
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
        $data['social_media_list'] = Social_media_platform::where(function ($query) use ($company_id) {
                            $query->where('company_id', $company_id)
                                  ->orWhereNull('company_id');
                        })->where('status',1)->get();
        $data['branch_social_media_platform'] = Branch_social_media_platform::where('branch_id',$request->id)->get();
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        // dd($data['branch_social_media_platform']);
        return view('branch.edit',$data);
    }

    public function update(Request $request){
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
            $social_media_name = $request->social_media_name;
            $social_media_link = $request->social_media_link;
            // dd($input);
            Branch_social_media_platform::where('branch_id',$request->id)->delete();
            if($social_media_id){
                $insertData = [];
                $insertData['branch_id'] = $request->id;
                // dd($social_media_id);
                foreach ($social_media_id as $key => $value) {
                    $insertData['social_media_platform_id'] = $value;
                    if($value == 'Other'){
                        $insertData['platform_name'] = $social_media_name[$key];
                    }
                    $insertData['link'] = $social_media_link[$key];
                    Branch_social_media_platform::create($insertData);
                }
                
            }

            toastr()->success('Branch updated successfully.');
            return redirect()->route('branch');
        }else{
            toastr()->warning('Branch already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Branch::where('id',$id)->delete();
        toastr()->success('Branch deleted successfully.');
        return redirect()->route('branch');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Branch::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Branch status change successfully.');
        return redirect()->route('branch');
    }

    public function view(Request $request){
        $data = [];
        $data['details'] = Branch::select(['branches.*','company_roles.name as role_name','companies.name as company_name'])
                                ->leftJoin('company_roles', 'company_roles.id', '=', 'branches.person_role')
                                ->leftJoin('companies', 'companies.id', '=', 'branches.company_id')
                                ->where('branches.id',$request->id)->first();

        if($data['details']){
            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_phonecode = ($country)?$country->phonecode:'';
            
            $country = Country::where('id',$data['details']->alt_country_id)->first();
            $data['details']->alt_country_phonecode = ($country)?$country->phonecode:'';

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
        }
        $data['branch_social_media_platforms'] = Branch_social_media_platform::select([
                'branch_social_media_platforms.*',
                'social_media_platforms.name as social_media_platform_name',
            ])
            ->leftJoin('social_media_platforms', 'social_media_platforms.id', '=', 'branch_social_media_platforms.social_media_platform_id')
            ->where('branch_social_media_platforms.branch_id', $request->id)
            ->get();
        $data['company_list'] = Company::where('status',1)->get();
        $data['company_details'] = Company::where('id',session()->get('pmz_user_company_id'))->first();
        return view('branch.view',$data);
    }
    
}
