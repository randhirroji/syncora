<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User;
use App\Models\Role;
use App\Models\Work_sector;
use App\Models\User_technology;
use App\Models\Branch;
use App\Models\User_role;
use App\Models\User_account;
use App\Models\User_location;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\User_asset;
use App\Models\User_communication;
use App\Models\User_role_history;
use App\Models\User_work_sector;
use App\Models\User_user_role_detail;
use App\Models\User_role_history_detail;
use App\Models\Email_footer;
use App\Models\User_role_metric;
use App\Models\User_role_user_role_type;
use App\Models\Company_bank;
use App\Models\Company_holding_type;
use App\Models\Company_account_type;
use App\Models\User_asset_type;
use App\Models\Technology;
use App\Models\User_type;

use DB;
use App\Services\PhpMailerService;

class EmployeeController extends Controller
{

    private function getEmployeeRoles($companyId)
    {
        return User_role::when($companyId, function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->where('status', 1)
                ->orderBy('name', 'ASC')
                ->get();
    }

    private function paginateEmployeeQuery($baseQuery, Request $request): array
    {
        $query = (clone $baseQuery)
                ->select(['users.*','user_roles.name as role_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id');

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'users.status', $request);
        $search = $this->applyTableSearch($query, ['users.first_name', 'users.middle_name', 'users.last_name', 'users.email', 'users.emp_id', 'user_roles.name'], $request);

        $list = $query->orderBy('users.created_at','DESC')->paginate($perPage)->withQueryString();
        foreach ($list as $value) {
            $value->communication = User_communication::where('user_id',$value->id)->where('is_readed',0)->where('user_type','user')->count();
        }

        return [
            'list' => $list,
            'search' => $search,
            'per_page' => $perPage,
            'status' => $status,
        ];
    }

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $roleId = $request->role_id;
        $isVerified = $request->has('is_verified') && $request->is_verified !== '' ? $request->is_verified : '1';

        $data['role_id'] = $roleId;
        $data['is_verified'] = $isVerified;
        $data['role_list'] = $this->getEmployeeRoles($companyId);

        $baseQuery = User::where('users.is_update', 1)
                ->where('users.status', '!=', 2);

        if ($companyId) {
            $baseQuery->where('users.company_id', $companyId);
        }
        if ($roleId) {
            $baseQuery->where('users.role_id', $roleId);
        }
        if ($isVerified === '1' || $isVerified === '0') {
            $baseQuery->where('users.is_verified', (int)$isVerified);
        }

        $data = array_merge($data, $this->paginateEmployeeQuery($baseQuery, $request));
        $data['total_count'] = (clone $baseQuery)->count();
        $data['active_count'] = (clone $baseQuery)->where('users.status',1)->count();
        $data['recently_added'] = (clone $baseQuery)->whereMonth('users.created_at', date('m'))->whereYear('users.created_at', date('Y'))->count();
        return view('employee.list',$data);
    }

    public function old(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $roleId = $request->role_id;
        $isVerified = $request->has('is_verified') && $request->is_verified !== '' ? $request->is_verified : 'all';

        $data['role_id'] = $roleId;
        $data['is_verified'] = $isVerified;
        $data['role_list'] = $this->getEmployeeRoles($companyId);

        $baseQuery = User::where('users.status', 2);
        if ($companyId) {
            $baseQuery->where('users.company_id', $companyId);
        }
        if ($roleId) {
            $baseQuery->where('users.role_id', $roleId);
        }
        if ($isVerified === '1' || $isVerified === '0') {
            $baseQuery->where('users.is_verified', (int)$isVerified);
        }

        $data = array_merge($data, $this->paginateEmployeeQuery($baseQuery, $request));
        $data['total_count'] = (clone $baseQuery)->where('users.is_update',1)->where('users.is_verified',1)->count();
        $data['active_count'] = (clone $baseQuery)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->count();
        $data['recently_added'] = (clone $baseQuery)->where('users.is_update',1)->where('users.is_verified',1)->whereMonth('users.created_at', date('m'))->whereYear('users.created_at', date('Y'))->count();
        return view('employee.old',$data);
    }

    public function pending(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $roleId = $request->role_id;

        $data['role_id'] = $roleId;
        $data['role_list'] = $this->getEmployeeRoles($companyId);

        $baseQuery = User::where('users.is_update', 0)->where('users.status', '!=', 2);
        if ($companyId) {
            $baseQuery->where('users.company_id', $companyId);
        }
        if ($roleId) {
            $baseQuery->where('users.role_id', $roleId);
        }

        $data = array_merge($data, $this->paginateEmployeeQuery($baseQuery, $request));
        $data['total_count'] = (clone $baseQuery)->count();
        $data['active_count'] = (clone $baseQuery)->where('users.status',1)->count();
        $data['recently_added'] = (clone $baseQuery)->whereMonth('users.created_at', date('m'))->whereYear('users.created_at', date('Y'))->count();

        return view('employee.pending',$data);
    }

    public function not_verified(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $roleId = $request->role_id;

        $data['role_id'] = $roleId;
        $data['role_list'] = $this->getEmployeeRoles($companyId);

        $baseQuery = User::where('users.is_update', 1)->where('users.is_verified', 0)->where('users.status', '!=', 2);
        if ($companyId) {
            $baseQuery->where('users.company_id', $companyId);
        }
        if ($roleId) {
            $baseQuery->where('users.role_id', $roleId);
        }

        $data = array_merge($data, $this->paginateEmployeeQuery($baseQuery, $request));
        $data['total_count'] = (clone $baseQuery)->count();
        $data['active_count'] = (clone $baseQuery)->where('users.status',1)->count();
        $data['recently_added'] = (clone $baseQuery)->whereMonth('users.created_at', date('m'))->whereYear('users.created_at', date('Y'))->count();
        return view('employee.not_verified',$data);
    }

    public function technology(Request $request){
        $data = [];
        $query = User_technology::select(['user_technologies.*',DB::raw("COUNT(*) as total_count")])
                                        ->leftJoin('users', 'users.id', '=', 'user_technologies.user_id')
                                        ->where('users.company_id',session()->get('pmz_user_company_id'))
                                        ->groupBy('user_technologies.name');

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['user_technologies.name'], $request);

        $data['list'] = $query->orderBy('user_technologies.rate',"DESC")->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        foreach ($data['list'] as $value) {
            $value->user_list = User_technology::select(['user_technologies.rate',"users.first_name","users.last_name"])
                                        ->leftJoin('users', 'users.id', '=', 'user_technologies.user_id')
                                        ->where("user_technologies.name",$value->name)
                                        ->get();
            $value->best_rating = User_technology::where("user_technologies.name",$value->name)->orderBy('user_technologies.rate',"DESC")->first();
        }

        // dd($data['list']);
        return view('employee.technology',$data);
    }

    public function add(){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['role_list'] = User_role::where('status',1)->where('company_id',$company_id)->get();
        $data['work_sector_list'] = Work_sector::where('status',1)->where('company_id', $company_id)->get();
        $data['branch_list'] = Branch::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        $data['user_type_list'] = User_type::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        return view('employee.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'role_id' => 'required',
                            'branch_id' => 'required',
                            'title' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'emp_id' => 'required',
                            'email' => 'required',
                            'join_date' => 'required'
                        ]);
        $loginCheck = User::where('email',$request->email)->first();
        $input = $request->all();
        // dd($input);
        if (!$loginCheck){
            $verification_code = md5(uniqid().$request->email);
            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['role_id'] = $request->role_id;
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['emp_id'] = $request->emp_id;
            $saveData['machine_id'] = $request->machine_id;
            $saveData['email'] = $request->email;
            $saveData['skype_id'] = $request->skype_id;
            $saveData['work_sector'] = $request->work_sector;
            $saveData['user_type_id'] = $request->user_type;
            $saveData['join_date'] = $request->join_date;
            $saveData['status'] = $request->status;
            $saveData['verification_code'] = $verification_code;
            $saveData['incorporation_date'] = $request->incorporation_date;

            $user_detail = User::create($saveData);
            $user_id = $user_detail->id;
            $work_sector = array_filter(explode(',', (string) $request->work_sector));

            if(!empty($work_sector)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                $insertData['company_id'] = session()->get('pmz_user_company_id');
                foreach($work_sector as $value){
                    $insertData['work_sector_id'] = $value;
                    User_work_sector::create($insertData);
                }
            }

            $percentage = $request->percentage;

            if(!empty($percentage) && is_array($percentage)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                foreach($percentage as $key => $value){
                    $insertData['percentage'] = $value;
                    $insertData['user_role_type_id'] = $key;
                    User_user_role_detail::create($insertData);
                }
            }

            $measurement_metrics = $request->measurement_metrics;

            if($measurement_metrics){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                foreach($measurement_metrics as $key => $value){
                    $insertData['value'] = $value;
                    $insertData['role_metric_id'] = $key;
                    User_role_metric::create($insertData);
                }
            }
                

            $insertData = [];
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            $insertData['user_id'] = $user_id;
            $insertData['role_id'] = $request->role_id;
            $insertData['start_date'] = date('Y-m-d');
            
            $user_role_history = User_role_history::create($insertData);

            $percentage = $request->percentage;

            if(!empty($percentage) && is_array($percentage)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                $insertData['user_role_history_id'] = $user_role_history->id;
                foreach($percentage as $key => $value){
                    $insertData['percentage'] = $value;
                    $insertData['user_role_type_id'] = $key;
                    User_role_history_detail::create($insertData);
                }
            }

            $saveData['verification_code'] = $verification_code;
            $saveData['name'] = $request->title." ".$request->first_name;
            $body = view('emails.user_create', $saveData)->render();
            
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Employee Created', $body);
            // dd($sent);
            toastr()->success('Employee added successfully.');
            return redirect()->route('employee.pending');
        }else{
            toastr()->warning('Employee already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['role_list'] = User_role::where('status',1)->where('company_id',$company_id)->get();
        $data['work_sector_list'] = Work_sector::where('status',1)->where('company_id', $company_id)->get();
        $data['details'] = User::select(['users.*','user_roles.name as role_name','user_types.name as user_type_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('user_types', 'user_types.id', '=', 'users.user_type_id')
                ->where('users.id',$request->id)->first();
        $data['branch_list'] = Branch::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        $data['user_type_list'] = User_type::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        $data['user_user_role_detail'] = [];

        $data['user_work_sectors'] = User_work_sector::select(['user_work_sectors.*',"work_sectors.name"])
                                        ->leftJoin('work_sectors', 'work_sectors.id', '=', 'user_work_sectors.work_sector_id')
                                        ->where('user_work_sectors.user_id',$request->id)->get();
        $data['details']->work_sector_ids = "";
        foreach($data['user_work_sectors'] as $value){
            if($data['details']->work_sector_ids){
                $data['details']->work_sector_ids = $data['details']->work_sector_ids.",".$value->work_sector_id;
            }else{
                $data['details']->work_sector_ids = $value->work_sector_id;
            }
        }
        return view('employee.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                        'title' => 'required',
                        'first_name' => 'required',
                        'last_name' => 'required',
                        'emp_id' => 'required',
                        'email' => 'required',
                        'join_date' => 'required'
                    ]);

        $input = $request->all();
        $loginCheck = User::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if($request->role_id){
                $saveData['role_id'] = $request->role_id;
            }
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['emp_id'] = $request->emp_id;
            $saveData['machine_id'] = $request->machine_id;
            $saveData['email'] = $request->email;
            $saveData['skype_id'] = $request->skype_id;
            $saveData['user_type_id'] = $request->user_type;
            $saveData['work_sector'] = $request->work_sector;
            $saveData['join_date'] = $request->join_date;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            User_work_sector::where('user_id',$loginCheck->id)->delete();
            $work_sector = explode(',',$request->work_sector);

            $insertData = [];
            $insertData['user_id'] = $loginCheck->id;
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            foreach($work_sector as $value){
                $insertData['work_sector_id'] = $value;
                User_work_sector::create($insertData);
            }

            // User_user_role_detail::where('user_id',$loginCheck->id)->delete();

            // $percentage = $request->percentage;

            // $insertData = [];
            // $insertData['user_id'] = $loginCheck->id;
            // foreach($percentage as $key => $value){
            //     $insertData['percentage'] = $value;
            //     $insertData['user_role_type_id'] = $key;
            //     User_user_role_detail::create($insertData);
            // }

            toastr()->success('Employee updated successfully.');

            if($loginCheck->is_update == 1){
                return redirect()->route('employee');
            }else{
                return redirect()->route('employee.pending');
            }
            
            
        }else{
            toastr()->warning('Employee already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User::where('id',$id)->delete();
        toastr()->success('Employee deleted successfully.');
        return redirect()->route('employee');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status == 1){
                $loginCheck->update(["status"=>0]);
            }elseif($loginCheck->status == 2){
                $loginCheck->update(["status"=>1]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Employee status change successfully.');
        return redirect()->route('employee');
    }

    public function is_verified(Request $request){
        $id = $request->id;

        $loginCheck = User::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_verified == 1){
                $loginCheck->update(["is_verified"=>0]);
            }else{
                $loginCheck->update(["is_verified"=>1]);

                $saveData = [];
                $saveData['name'] = $loginCheck->title." ".$loginCheck->first_name;
                $saveData['email'] = $loginCheck->email;
                $saveData['email_content'] = Email_footer::first();
                $body = view('emails.user_verified', $saveData)->render();
                $mailer = new PhpMailerService();
                $sent = $mailer->sendMail($saveData['email'], 'User Verification Confirmation Email', $body);
            }
        }

        toastr()->success('Employee verified status successfully.');
        return redirect()->route('employee');
    }
    

    public function view(Request $request){
        $id = $request->id;
        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name','user_types.name as user_type_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
            ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
            ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
            ->leftJoin('user_types', 'user_types.id', '=', 'users.user_type_id')
            ->where('users.id',$id)->first();

        if($data['details']){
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

        $data['account_list'] = User_account::where('user_id',$id)->get();
        $data['technology_list'] = User_technology::where('user_id',$id)->get();
        $data['location_list'] = User_location::where('user_id',$id)->get();
        $data['communication_list'] = User_communication::where('user_id',$id)->get();
        $data['asset_list'] = User_asset::select(['user_assets.*','user_asset_types.name as asset_type_name'])
                                ->leftJoin('user_asset_types', 'user_asset_types.id', '=', 'user_assets.asset_type_id')
                                ->where('user_assets.user_id',$id)->get();
        $data['type'] = $request->type;

        if($data['type'] == "communication"){
            User_communication::where('user_type','user')->where('user_id',$id)->update(['is_readed'=>1]);
        }
        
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

        return view('employee.view',$data);
    }

    public function check_email(Request $request){
        $email = $request->email;
        $result = User::where('email',$email)->first();

        if($result){
            echo true;
        }else{
            echo false;
        }
        exit;
    }

    public function check_emp_id(Request $request){
        $emp_id = $request->emp_id;
        $result = User::where('emp_id',$emp_id)->first();

        if($result){
            echo true;
        }else{
            echo false;
        }
        exit;
    }

    public function notify(Request $request){
        $id = $request->id;

        $details = User::where('id',$request->id)->first();

        if($details){
            $saveData = [];
            $saveData['name'] = $details->title." ".$details->first_name;
            $saveData['email'] = $details->email;
            $body = view('emails.user_is_notify', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Company Notify', $body);
        }

        toastr()->success('Employee notify successfully.');
        return redirect()->route('employee.view',['id'=>$id,"type"=>"communication"]);
    }

    public function send_verify_email(Request $request){

        $user_id = $request->user_id;
        $email_personal = $request->email_personal;

        $details = User::where('id',$request->user_id)->first();

        if($details){

            $verification_code = 123456;
            $details->update(['verification_code'=>$verification_code]);

            $saveData = [];
            $saveData['name'] = $details->title." ".$details->first_name;
            $saveData['email'] = $email_personal;
            $saveData['verification_code'] = $verification_code;
            $saveData['email_content'] = Email_footer::first();

            $body = view('emails.user_verification_code', $saveData)->render();
            $mailer = new PhpMailerService();
            $sent = $mailer->sendMail($saveData['email'], 'Verification Code', $body);

            echo 1;
        }else{
            echo 0;
        }
        exit;
    }

    public function verify_email(Request $request){

        $user_id = session()->get('pmz_user_id');
        $verification_code = $request->verification_code;

        $details = User::where('id',$user_id)->where('verification_code',$verification_code)->first();

        if($details){
            $details->update(['email_personal_verify'=>1,'verification_code'=>'']);
            echo 1;
        }else{
            echo 0;
        }
        exit;
    }

    public function role_history(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $id = $request->id;
        $data = [];
        $query = User_role_history::select(['user_role_histories.*','user_roles.name as role_name'])
                            ->leftJoin('user_roles', 'user_roles.id', '=', 'user_role_histories.role_id')
                            ->where('user_id',$id);

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['user_roles.name', 'user_role_histories.start_date', 'user_role_histories.end_date'], $request);

        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['role_list'] = User_role::where('status',1)->where('company_id',$company_id)->get();
        $data['user_id'] = $id;
        return view('employee.role_history',$data);
    }

    public function change_role(Request $request){
        $input = $request->all();
        // dd($input);
        $user_id = $request->user_id;
        $user_role_id = $request->user_role_id;

        User_role_history::where('user_id',$user_id)->where('status',1)->update(['end_date'=>date('Y-m-d'),'status'=>0]);

        $saveData = [];
        $saveData['company_id'] = session()->get('pmz_user_company_id');
        $saveData['user_id'] = $user_id;
        $saveData['role_id'] = $user_role_id;
        $saveData['start_date'] = date('Y-m-d');
        
        $user_role_history = User_role_history::create($saveData);

        $percentage = $request->percentage;

        $insertData = [];
        $insertData['user_id'] = $user_id;
        $insertData['user_role_history_id'] = $user_role_history->id;
        foreach($percentage as $key => $value){
            $insertData['percentage'] = $value;
            $insertData['user_role_type_id'] = $key;
            User_role_history_detail::create($insertData);
        }
        
        User::where('id',$user_id)->update(['role_id'=>$user_role_id,'incorporation_date'=>date('Y-m-d')]);

        User_user_role_detail::where('user_id',$user_id)->delete();

        $percentage = $request->percentage;

        $insertData = [];
        $insertData['user_id'] = $user_id;
        foreach($percentage as $key => $value){
            $insertData['percentage'] = $value;
            $insertData['user_role_type_id'] = $key;
            User_user_role_detail::create($insertData);
        }

        User_role_metric::where('user_id',$user_id)->delete();

        $measurement_metrics = $request->measurement_metrics;

        $insertData = [];
        $insertData['user_id'] = $user_id;
        foreach($measurement_metrics as $key => $value){
            $insertData['value'] = $value;
            $insertData['role_metric_id'] = $key;
            User_role_metric::create($insertData);
        }

        toastr()->success('User role changed successfully.');
        return redirect()->route('employee.role_history', ['id' => $user_id]);
    }



    public function old_add(){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['role_list'] = User_role::where('status',1)->where('company_id',$company_id)->get();
        $data['work_sector_list'] = Work_sector::where('status',1)->where('company_id', $company_id)->get();
        $data['branch_list'] = Branch::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        return view('employee.old_add',$data);
    }

    public function old_save(Request $request){
        $validatedData = $request->validate([
                            'role_id' => 'required',
                            'branch_id' => 'required',
                            'title' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'emp_id' => 'required',
                            'email' => 'required',
                            'join_date' => 'required'
                        ]);
        $loginCheck = User::where('email',$request->email)->first();
        $input = $request->all();
        // dd($input);
        if (!$loginCheck){
            $verification_code = md5(uniqid().$request->email);
            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['role_id'] = $request->role_id;
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['emp_id'] = $request->emp_id;
            $saveData['machine_id'] = $request->machine_id;
            $saveData['email'] = $request->email;
            $saveData['skype_id'] = $request->skype_id;
            $saveData['work_sector'] = $request->work_sector;
            $saveData['join_date'] = $request->join_date;
            $saveData['status'] = 2;
            $saveData['verification_code'] = $verification_code;
            $saveData['incorporation_date'] = $request->incorporation_date;

            $user_detail = User::create($saveData);
            $user_id = $user_detail->id;
            $work_sector = array_filter(explode(',', (string) $request->work_sector));

            if(!empty($work_sector)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                $insertData['company_id'] = session()->get('pmz_user_company_id');
                foreach($work_sector as $value){
                    $insertData['work_sector_id'] = $value;
                    User_work_sector::create($insertData);
                }
            }

            $percentage = $request->percentage;

            if(!empty($percentage) && is_array($percentage)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                foreach($percentage as $key => $value){
                    $insertData['percentage'] = $value;
                    $insertData['user_role_type_id'] = $key;
                    User_user_role_detail::create($insertData);
                }
            }

            $measurement_metrics = $request->measurement_metrics;

            if($measurement_metrics){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                foreach($measurement_metrics as $key => $value){
                    $insertData['value'] = $value;
                    $insertData['role_metric_id'] = $key;
                    User_role_metric::create($insertData);
                }
            }
                

            $insertData = [];
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            $insertData['user_id'] = $user_id;
            $insertData['role_id'] = $request->role_id;
            $insertData['start_date'] = date('Y-m-d');
            
            $user_role_history = User_role_history::create($insertData);

            $percentage = $request->percentage;

            if(!empty($percentage) && is_array($percentage)){
                $insertData = [];
                $insertData['user_id'] = $user_id;
                $insertData['user_role_history_id'] = $user_role_history->id;
                foreach($percentage as $key => $value){
                    $insertData['percentage'] = $value;
                    $insertData['user_role_type_id'] = $key;
                    User_role_history_detail::create($insertData);
                }
            }

            // $saveData['verification_code'] = $verification_code;
            // $saveData['name'] = $request->title." ".$request->first_name;
            // $body = view('emails.user_create', $saveData)->render();
            
            // $mailer = new PhpMailerService();
            // $sent = $mailer->sendMail($saveData['email'], 'Employee Created', $body);
            // dd($sent);
            toastr()->success('Employee added successfully.');
            return redirect()->route('employee.old_personal',['id'=>$user_id]);
        }else{
            toastr()->warning('Employee already exist');
            return back()->withInput();
        }
    }

    public function old_edit(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['role_list'] = User_role::where('status',1)->where('company_id',$company_id)->get();
        $data['work_sector_list'] = Work_sector::where('status',1)->where('company_id', $company_id)->get();
        $data['details'] = User::select(['users.*','user_roles.name as role_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->where('users.id',$request->id)->first();
        $data['branch_list'] = Branch::select('name','id')->where('company_id',$company_id)->where('status',1)->get();
        $data['user_user_role_detail'] = [];

        $data['user_work_sectors'] = User_work_sector::select(['user_work_sectors.*',"work_sectors.name"])
                                        ->leftJoin('work_sectors', 'work_sectors.id', '=', 'user_work_sectors.work_sector_id')
                                        ->where('user_work_sectors.user_id',$request->id)->get();

        return view('employee.old_edit',$data);
    }

    public function old_update(Request $request){
        $validatedData = $request->validate([
                        'title' => 'required',
                        'first_name' => 'required',
                        'last_name' => 'required',
                        'emp_id' => 'required',
                        'email' => 'required',
                        'join_date' => 'required'
                    ]);

        $input = $request->all();
        $loginCheck = User::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if($request->role_id){
                $saveData['role_id'] = $request->role_id;
            }
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['emp_id'] = $request->emp_id;
            $saveData['machine_id'] = $request->machine_id;
            $saveData['email'] = $request->email;
            $saveData['skype_id'] = $request->skype_id;
            $saveData['work_sector'] = $request->work_sector;
            $saveData['join_date'] = $request->join_date;
            $saveData['status'] = 2;

            $loginCheck->update($saveData);

            User_work_sector::where('user_id',$loginCheck->id)->delete();
            $work_sector = explode(',',$request->work_sector);

            $insertData = [];
            $insertData['user_id'] = $loginCheck->id;
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            foreach($work_sector as $value){
                $insertData['work_sector_id'] = $value;
                User_work_sector::create($insertData);
            }

            toastr()->success('Employee updated successfully.');

            return redirect()->route('employee.old_personal',['id'=>$loginCheck->id]);
            
            
        }else{
            toastr()->warning('Employee already exist');
            return back()->withInput();
        }
    }

    public function old_personal(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $data['details'] = User::select(['users.*','user_roles.name as role_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->where('users.id',$request->id)->first();
        $data['country_list'] = Country::where('status',1)->get();
        $data['work_sector_list'] = Work_sector::where('status',1)->where('company_id', $company_id)->get();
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
        return view('employee.old_personal',$data);
    }

    public function old_personal_save(Request $request){
        $loginCheck = User::where('id',$request->id)->first();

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

            $loginCheck->update($saveData);

            toastr()->success('Employee updated successfully.');
            return redirect()->route('employee.old_verification',['id'=>$request->id]);
        }else{
            toastr()->warning('Current password does not match!');
            return back()->withInput();
        }
    }



    public function old_verification(Request $request){
        $user_id = $request->id;
        $data = [];
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',$user_id)->first();
        // dd($data['details']);
        $data['communication_count'] = User_communication::where('user_id',$user_id)->count();
        return view('employee.old_verification',$data);     
    }

    public function old_verification_save(Request $request){
        $input = $request->all();
        $loginCheck = User::where('id',$request->id)->first();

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

            toastr()->success('Employee updated successfully.');
            // return redirect()->route('employee.old');
            return redirect()->route('employee.old_bank',['id'=>$request->id]);
        }else{
            toastr()->warning('Current password does not match!');
            return back()->withInput();
        }
    }

    public function old_bank(Request $request){
        $user_id = $request->id;
        $data = [];
        $data['user_id'] = $user_id;
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',$user_id)->first();

        if($data['details']->same_as == 1){
            $country_id = $data['details']->p_country;
        }else{
            $country_id = $data['details']->c_country;
        }
        $data['account_list'] = User_account::select(['user_accounts.*','company_banks.name as bank_name','company_banks.id as bank_id','company_holding_types.name as account_type','company_holding_types.id as account_type_id','company_account_types.name as account_holder_type','company_account_types.id as account_holder_type_id'])
                    ->leftJoin('company_banks', 'company_banks.id', '=', 'user_accounts.bank_name')
                    ->leftJoin('company_holding_types', 'company_holding_types.id', '=', 'user_accounts.account_type')
                    ->leftJoin('company_account_types', 'company_account_types.id', '=', 'user_accounts.account_holder_type')
                    ->where('user_accounts.user_id',$user_id)->get();
        $data['bank_list'] = Company_bank::where('status',1)->get();
        $data['holding_type_list'] = Company_holding_type::where('status',1)->get();
        $data['account_type_list'] = Company_account_type::where('status',1)->get();
        

        return view('employee.old_bank',$data);   
    }

    public function old_bank_save(Request $request){
        $input = $request->all();
        // dd($input);
        $user_id = $request->user_id;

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
            $saveData['user_id'] = $user_id;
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
        return redirect()->route('employee.old_bank',['id'=>$user_id]);
    }

    public function old_asset(Request $request){
        $user_id = $request->id;
        $data = [];
        $data['user_id'] = $user_id;
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',$user_id)->first();
        $data['asset_list'] = User_asset::select(['user_assets.*','user_asset_types.name as asset_type_name'])
                                ->leftJoin('user_asset_types', 'user_asset_types.id', '=', 'user_assets.asset_type_id')
                                ->where('user_assets.user_id',$user_id)->get();

        $data['asset_type_list'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        

        return view('employee.old_asset',$data);   
    }

    public function old_asset_save(Request $request){
        $input = $request->all();
        // dd($input);
        $user_id = $request->user_id;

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
            $saveData['user_id'] = $user_id;
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['asset_type_id'] = $request->asset_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['type'] = $request->type;

            User_asset::create($saveData);

            toastr()->success('Profile asset added successfully.');
        }
        return redirect()->route('employee.old_asset',['id'=>$user_id]);
    }

    public function old_technology(Request $request){
        $user_id = $request->id;
        $data = [];
        $data['user_id'] = $user_id;
        $data['details'] = User::select(['users.*','user_roles.name as role_name','companies.name as company_name','work_sectors.name as work_sector_name'])
                ->leftJoin('user_roles', 'user_roles.id', '=', 'users.role_id')
                ->leftJoin('companies', 'companies.id', '=', 'users.company_id')
                ->leftJoin('work_sectors', 'work_sectors.id', '=', 'users.work_sector')
                ->where('users.id',$user_id)->first();
        
        $data['communication_count'] = User_communication::where('user_id',$user_id)->count();

        $data['user_technology_list'] = User_technology::select(['user_technologies.*','technologies.name as technology_name'])
                ->leftJoin('technologies', 'technologies.id', '=', 'user_technologies.name')
                ->where('user_technologies.user_id',$user_id)->get();

        $data['technology_list'] = Technology::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        return view('employee.old_technology',$data);   
    }

    public function old_technology_save(Request $request){
        $input = $request->all();
        // dd($input);
        $user_id = $request->user_id;

        $project_version = User_technology::where('id',$request->technology_id)->first();
        
        if($project_version){
            $saveData = [];
            $saveData['name'] = $request->technology_name;
            $saveData['rate'] = $request->technology_rate;

            $project_version->update($saveData);
            toastr()->success('Profile bank updated successfully.');
        }else{
            $user_technology = User_technology::where('name',$request->technology_name)->where('user_id',$user_id)->first();

            if(!$user_technology){
                $saveData = [];
                $saveData['user_id'] = $user_id;
                $saveData['name'] = $request->technology_name;
                $saveData['rate'] = $request->technology_rate;

                User_technology::create($saveData);

                toastr()->success('Profile technology added successfully.');
            }else{
                toastr()->error('Profile technology already added.');
            }
        }
        return redirect()->route('employee.old_technology',['id'=>$user_id]);
    }
    
}
