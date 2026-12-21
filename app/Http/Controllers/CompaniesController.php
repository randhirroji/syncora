<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Company_role;
use App\Models\Company_communication;
use App\Models\Branch;
use App\Models\Branch_social_media_platform;
use App\Models\Company_social_media_platform;
use App\Models\Email_footer;

use App\Services\PhpMailerService;


class CompaniesController extends Controller
{
    
    public function list(Request $request){
        $data = [];
        $query = Company::select(['companies.*','company_roles.name as role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                ->where('companies.is_update',1)->where('companies.is_verified',1);

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'companies.name',
            'companies.email',
            'companies.person_first_name',
            'companies.person_middle_name',
            'companies.person_last_name',
            'company_roles.name',
        ], $request);

        $data['list'] = $query->orderBy('companies.created_at','DESC')->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key => $value){
            $value->communication = Company_communication::where('company_id',$value->id)->where('is_readed',0)->where('user_type','company')->count();
        }
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Company::where('companies.is_update',1)->where('companies.is_verified',1)->count();
        $data['active_count'] = Company::where('companies.is_update',1)->where('companies.is_verified',1)->where('status',1)->count();
        $data['recently_added'] = Company::where('companies.is_update',1)->where('companies.is_verified',1)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('company.list',$data);
    }

    public function pending(Request $request){
        $data = [];
        $query = Company::select(['companies.*','company_roles.name as role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                ->where('companies.is_update',0);

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'companies.name',
            'companies.email',
            'companies.person_first_name',
            'companies.person_middle_name',
            'companies.person_last_name',
            'company_roles.name',
        ], $request);

        $data['list'] = $query->orderBy('companies.created_at','DESC')->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key => $value){
            $value->communication = Company_communication::where('company_id',$value->id)->where('is_readed',0)->where('user_type','company')->count();
        }
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Company::where('companies.is_update',0)->count();
        $data['active_count'] = Company::where('companies.is_update',0)->where('status',1)->count();
        $data['recently_added'] = Company::where('companies.is_update',0)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();

        return view('company.pending',$data);
    }

    public function not_verified(Request $request){
        $data = [];
        $query = Company::select(['companies.*','company_roles.name as role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                ->where('companies.is_update',1)->where('companies.is_verified',0);

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'companies.name',
            'companies.email',
            'companies.person_first_name',
            'companies.person_middle_name',
            'companies.person_last_name',
            'company_roles.name',
        ], $request);

        $data['list'] = $query->orderBy('companies.created_at','DESC')->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key => $value){
            $value->communication = Company_communication::where('company_id',$value->id)->where('is_readed',0)->where('user_type','company')->count();
        }
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Company::where('companies.is_update',1)->where('companies.is_verified',0)->count();
        $data['active_count'] = Company::where('companies.is_update',1)->where('companies.is_verified',0)->where('status',1)->count();
        $data['recently_added'] = Company::where('companies.is_update',1)->where('companies.is_verified',0)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        // dd($data['list']);
        return view('company.not_verified',$data);
    }

    public function add(){
        
        $data = [];
        $data['company_role_list'] = Company_role::where('status',1)->get();
        $data['country_list'] = Country::where('status',1)->get();
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        return view('company.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required',
                            'valid_till' => 'required',
                            'person_title' => 'required',
                            'email' => 'required',
                            'contact' => 'required'
                        ]);

        $loginCheck = Company::where('email',$request->email)->first();

        if (!$loginCheck){

            $verification_code = md5(uniqid().$request->email);
            $saveData = [];
            if ($image = $request->file('logo')){
                $saveData['logo'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/company/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['logo']);


                $destinationPath = public_path('/uploads/company');
                $image->move($destinationPath, $saveData['logo']);
            }
            $saveData['name'] = $request->name;
            $saveData['valid_till'] = $request->valid_till;
            $saveData['person_title'] = $request->person_title;
            $saveData['person_first_name'] = $request->person_first_name;
            $saveData['person_middle_name'] = $request->person_middle_name;
            $saveData['person_last_name'] = $request->person_last_name;
            $saveData['person_role'] = $request->person_role;
            $saveData['email'] = $request->email;
            $saveData['alt_email'] = $request->alt_email;
            $saveData['dl_exp_date'] = $request->dl_exp_date;
            $saveData['country_id'] = $request->country_id;
            $saveData['contact'] = $request->contact;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_contact'] = $request->alt_contact;
            $saveData['status'] = $request->status;
            $saveData['verification_code'] = $verification_code;

            
            Company::create($saveData);

            $saveData['email_content'] = Email_footer::first();
            
            $body = view('emails.company_create', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Company Created', $body);
        
            toastr()->success('Company added successfully.');
            return redirect()->route('companies.pending');
        }else{
            toastr()->warning('Company already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Company::select(['companies.*','company_roles.name as person_role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                ->where('companies.id',$request->id)->first();
        $data['company_role_list'] = Company_role::where('status',1)->get();
        $data['country_list'] = Country::where('status',1)->get();
        $data['title_list'] = [['id'=>"Mr","name"=>"Mr"],['id'=>"Mrs","name"=>"Mrs"],['id'=>"Other","name"=>"Other"]];
        $country_detail = Country::where('id',$data['details']->country_id)->first();

        if($country_detail){
            $data['details']->country = $country_detail->name.'( '.$country_detail->phonecode.' )';
        }

        if($data['details']){
            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_name = ($country)?$country->name:'';

            $country = Country::where('id',$data['details']->alt_country_id)->first();
            $data['details']->alt_country_name = ($country)?$country->name:'';
        }

        return view('company.edit',$data);
    }

    public function update(Request $request){

        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Company::where(
            [
                'id'=> $request->id
            ])->first();

        if ($loginCheck){

            $verification_code = md5(uniqid().$request->email);

            $saveData = [];
            if ($image = $request->file('logo')){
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
            $saveData['name'] = $request->name;
            $saveData['valid_till'] = $request->valid_till;
            $saveData['person_title'] = $request->person_title;
            $saveData['person_first_name'] = $request->person_first_name;
            $saveData['person_middle_name'] = $request->person_middle_name;
            $saveData['person_last_name'] = $request->person_last_name;
            $saveData['person_role'] = $request->person_role;
            $saveData['email'] = $request->email;
            $saveData['alt_email'] = $request->alt_email;
            $saveData['dl_exp_date'] = $request->dl_exp_date;
            $saveData['country_id'] = $request->country_id;
            $saveData['contact'] = $request->contact;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_contact'] = $request->alt_contact;
            $saveData['verification_code'] = $verification_code;
            $saveData['status'] = $request->status;

           
            $loginCheck->update($saveData);

            if($loginCheck->email != $request->email){
                $saveData['email_content'] = Email_footer::first();

                $body = view('emails.company_create', $saveData)->render();
                $mailer = new PhpMailerService();
                $sent = $mailer->sendMail($saveData['email'], 'Company Created', $body);
            }

            toastr()->success('Company updated successfully.');

            if($loginCheck->is_update == 1 && $loginCheck->is_verified == 1){
                return redirect()->route('companies');
            }else if($loginCheck->is_update == 0){
                return redirect()->route('companies.pending');
            }else if($loginCheck->is_update == 1 && $loginCheck->is_verified == 0){
                return redirect()->route('companies.not_verified');
            }else{
                return redirect()->route('companies');
            }
            
        }else{
            toastr()->warning('Company does not match!');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        $loginCheck = Company::where('id',$id)->first();

        if($loginCheck){
            Company::where('id',$id)->delete();
        }
        toastr()->success('Company deleted successfully.');
        return redirect()->route('companies');
    }

    public function change(Request $request){
        $id = $request->id;
        $type = $request->type;

        $loginCheck = Company::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Company status change successfully.');

        if($type == 1){
            return redirect()->route('companies');
        }else if($type == 2){
            return redirect()->route('companies.pending');
        }else if($type == 3){
            return redirect()->route('companies.not_verified');
        }else{
            return redirect()->route('companies');
        }
    }

    public function is_verified(Request $request){
        $id = $request->id;

        $loginCheck = Company::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_verified == 1){
                $loginCheck->update(["is_verified"=>0]);
            }else{
                $saveData = [];
                $saveData['name'] = $loginCheck->name;            
                $saveData['email'] = $loginCheck->email;            
                $saveData['email_content'] = Email_footer::first();

                $body = view('emails.company_verified', $saveData)->render();
                $mailer = new PhpMailerService();
                $sent = $mailer->sendMail($saveData['email'], 'Company Verification Confirmation Email', $body);

                $loginCheck->update(["is_verified"=>1]);
            }
        }

        toastr()->success('Company verified status successfully.');
        return redirect()->route('companies');
    }

    public function view(Request $request){
        $data = [];
        $data['details'] = Company::select(['companies.*','business_types.name as business_type_name','company_roles.name as role_name'])
                                ->leftJoin('business_types', 'companies.business_type_id', '=', 'business_types.id')
                                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                                ->where('companies.id',$request->id)->first();
        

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
        $data['company_social_media_platforms'] = Company_social_media_platform::select([
                'company_social_media_platforms.*',
                'social_media_platforms.name as social_media_platform_name',
            ])
            ->leftJoin('social_media_platforms', 'social_media_platforms.id', '=', 'company_social_media_platforms.social_media_platform_id')
            ->where('company_social_media_platforms.company_id', $request->id)
            ->get();

        $data['communication_list'] = Company_communication::where('company_id',$request->id)->get();
        $data['branch_list'] = Branch::select(['branches.*','company_roles.name as role_name','companies.name as company_name'])
                                ->leftJoin('company_roles', 'company_roles.id', '=', 'branches.person_role')
                                ->leftJoin('companies', 'companies.id', '=', 'branches.company_id')
                                ->where('branches.company_id',$request->id)->get();

        $branchSocialByBranch = collect();
        $branchIds = $data['branch_list']->pluck('id')->filter()->values();
        if ($branchIds->isNotEmpty()) {
            $branchSocialByBranch = Branch_social_media_platform::select([
                    'branch_social_media_platforms.*',
                    'social_media_platforms.name as social_media_platform_name',
                ])
                ->leftJoin('social_media_platforms', 'social_media_platforms.id', '=', 'branch_social_media_platforms.social_media_platform_id')
                ->whereIn('branch_social_media_platforms.branch_id', $branchIds)
                ->get()
                ->groupBy('branch_id');
        }

        foreach($data['branch_list'] as $key => $value){
            $value->social_media_platforms = $branchSocialByBranch->get($value->id, collect())->values();

            $country = Country::where('id',$value->country_id)->first();
            $value->country_id = ($country)?$country->phonecode:'';

            $country = Country::where('id',$value->alt_country_id)->first();
            $value->alt_country_id = ($country)?$country->phonecode:'';

            $country = Country::where('id',$value->p_country)->first();
            $value->p_country = ($country)?$country->name:'';

            $country = State::where('id',$value->p_state)->first();
            $value->p_state = ($country)?$country->name:'';

            $country = City::where('id',$value->p_city)->first();
            $value->p_city = ($country)?$country->name:'';

            $country = Country::where('id',$value->c_country)->first();
            $value->c_country = ($country)?$country->name:'';

            $country = State::where('id',$value->c_state)->first();
            $value->c_state = ($country)?$country->name:'';

            $country = City::where('id',$value->c_city)->first();
            $value->c_city = ($country)?$country->name:'';
        }
        $data['type'] = $request->type;

        if($data['type'] == "communication"){
            Company_communication::where('user_type','company')->where('company_id',$request->id)->update(['is_readed'=>1]);
        }
        return view('company.view',$data);
    }

    public function notify(Request $request){
        $id = $request->id;

        $details = Company::where('id',$request->id)->first();

        if($details){
            $saveData = [];
            $saveData['name'] = $details->name;
            $saveData['email'] = $details->email;
            
            $saveData['email_content'] = Email_footer::first();

            $body = view('emails.company_is_notify', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Admin Notify', $body);
        }

        toastr()->success('Company notify successfully.');
        return redirect()->route('companies.view',['id'=>$id,"type"=>"communication"]);
    }

    public function sendMail(Request $request){
        $id = $request->id;
        $type = $request->type;

        $loginCheck = Company::where('id',$request->id)->first();

        if($loginCheck){
            $saveData = [];
            $saveData['name'] = $loginCheck->name;
            $saveData['email'] = $loginCheck->email;
            $saveData['verification_code'] = $loginCheck->verification_code;
            $saveData['email_content'] = Email_footer::first();

            $body = view('emails.company_create', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Company Created', $body);
        }

        if($type == 1){
            return redirect()->route('companies');
        }else if($type == 2){
            return redirect()->route('companies.pending');
        }else if($type == 3){
            return redirect()->route('companies.not_verified');
        }else{
            return redirect()->route('companies');
        }

            
    }

    public function download_csv(){
        $fileName = 'companies.csv';

        $list = Company::select(['companies.*','company_roles.name as role_name'])
                ->leftJoin('company_roles', 'company_roles.id', '=', 'companies.person_role')
                ->where('companies.is_update',1)
                ->where('companies.is_verified',1)
                ->orderBy('companies.created_at','DESC')
                ->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($list) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["ID","Company Name","Company Email","Contact Person Name","Role","Contact","Valid Till","Is Verified","Status","Created Date"]);
            foreach ($list as $row) {
                $personName = (strtolower((string)$row->person_title) != "other" && $row->person_title)
                    ? $row->person_title.' '.$row->person_first_name.' '.$row->person_middle_name.' '.$row->person_last_name
                    : $row->person_first_name.' '.$row->person_middle_name.' '.$row->person_last_name;
                $personName = trim(preg_replace('/\s+/', ' ', $personName));
                $isVerified = ($row->is_verified == 1) ? 'Yes' : 'No';
                $status = ($row->status == 1) ? 'Active' : 'Inactive';
                fputcsv($file, [
                    $row->id,
                    $row->name,
                    $row->email,
                    $personName,
                    $row->role_name,
                    $row->contact,
                    $row->valid_till,
                    $isVerified,
                    $status,
                    $row->created_at
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}
