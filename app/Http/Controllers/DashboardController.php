<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Project_user;
use App\Models\User;
use App\Models\User_leave;
use App\Models\Branch;
use App\Models\Holiday;
use App\Models\User_time_sheet;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Project;
use App\Models\Project_issue;
use App\Models\Project_launch_countries;
use App\Models\Project_deployment_target_user;
use App\Models\Project_scope;
use App\Models\Project_module;
use App\Models\Project_faq;
use App\Models\Project_version;
use App\Models\Project_nda;
use App\Models\Company_activity;
use App\Models\User_activity;
use DB;
use DateTime;

class DashboardController extends Controller
{


    public function getYearWeekend($start_date,$end_date){
        $begin  = new DateTime($start_date);
        $end    = new DateTime($end_date);
        $returnCount = 0;
        while ($begin <= $end){
            if($begin->format("D") == "Sun" || $begin->format("D") == "Sat"){
                $returnCount = $returnCount + 1;
            }
            $begin->modify('+1 day');
        }
        return $returnCount;
    }

    public function getDateDiffDay($start_date,$end_date){
        $date1=date_create($start_date);
        $date2=date_create($end_date);
        $diff=date_diff($date1,$date2);
        return $diff->format("%a");
    }

    public function index(){
        $data = [];
        $data['project_list'] = Project_user::select(['projects.*','products.name as product_name','products.icon as product_icon'])
                            ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('project_users.user_id',session()->get('pmz_user_id'))
                            ->where('project_users.status',1)
                            ->orderBy('id','DESC')->get();

        $data['pending_project_list'] = Project_user::select(['projects.*','products.name as product_name','products.icon as product_icon'])
                            ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('project_users.user_id',session()->get('pmz_user_id'))
                            ->where('project_users.status',0)
                            ->orderBy('id','DESC')->get();

        $data['issue_list'] = Project_issue::select('projects.*','products.name as product_name','products.icon as product_icon')
                            ->leftJoin('projects', 'projects.id', '=', 'project_issues.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('project_issues.status',1)
                            ->where('project_issues.assign_user_id',session()->get('pmz_user_id'))
                            ->groupBy()
                            ->get();

        $data['user_activity'] = User_activity::where('company_id',session()->get('pmz_user_company_id'))->get();

        $data['module_list'] = [];
        $data['leave_list'] = User_leave::where('user_id',session()->get('pmz_user_id'))->get();

        $year = date('Y');
        $data['start_date'] = $year.'-04-01';
        $data['end_date'] = ($year+1).'-03-31';

        $holiday_detail = Holiday::select(['holidays.*','holiday_masters.name as title'])
                                ->leftJoin('holiday_masters', 'holiday_masters.id', '=', 'holidays.holiday_master_id')
                                ->where('holidays.status',1)->where('holidays.company_id',session()->get('pmz_user_company_id'))->get();
        $data['holiday_list'] = $holiday_detail;
        $data['total_holiday'] = 0;
        $data['total_weekend'] = $this->getYearWeekend($data['start_date'],$data['end_date']);
        $data['days'] = (int) $this->getDateDiffDay($data['start_date'],$data['end_date']);
        foreach($holiday_detail as $key=>$value){
            // dd($value);
            $t_start = strtotime($value->t_start);
            $t_end = strtotime($value->t_end);

            $secs = $t_end - $t_start;

            $days = ($secs) / 86400;

            $data['total_holiday'] = $data['total_holiday'] + $days+1;
        }
                                // dd($data);
        $data['total_day'] = $data['days'] - $data['total_holiday'] - $data['total_weekend'];

        $user_leave_detial = User_leave::where('user_id',session()->get('pmz_user_id'))->where('status',1)->get();

        $data['total_leave_hour'] = 0;
        foreach($user_leave_detial as $value){
            // dd($value);
            if($value->leave_type == 1){
                $t_start = strtotime($value->from_date);
                $t_end = strtotime($value->to_date);

                $secs = $t_end - $t_start;

                $days = ($secs) / 86400;

                $data['total_leave_hour'] = $data['total_leave_hour'] + (($days+1) * 10);
            }else{
                $data['total_leave_hour'] = $data['total_leave_hour'] + $value->leave_hours;
            }
        }

        $timesheet_detial = User_time_sheet::where('sheet_date','>=',$data['start_date'])->where('sheet_date','<=',$data['end_date'])->where('user_id',session()->get('pmz_user_id'))->get();

        $total_hour = 0;
        $total_minute = 0;
        foreach($timesheet_detial as $value){
            $total_hour = $total_hour + $value->hours;
            $total_minute = $total_minute + $value->minutes;
        }

        $total_hour = $total_hour + (int) ($total_minute/60);
        $total_minute = ($total_minute%60);

        $data['total_hour'] = $total_hour;
        $data['total_minute'] = $total_minute;
        $data['timesheet_detial'] = $timesheet_detial;

        if(!empty(session()->get('pmz_user_latitude'))){
            $data['latitude'] = session()->get('pmz_user_latitude');
            $data['longitude'] = session()->get('pmz_user_longitude');
            $data['accuracy'] = session()->get('pmz_user_accuracy');
        }else{
            $data['latitude'] = "";
            $data['longitude'] = "";
            $data['accuracy'] = "";
        }

        $data['user_details'] = User::where('id',session()->get('pmz_user_id'))->first();

        if($data['user_details']){
            $country = Country::where('id',$data['user_details']->p_country)->first();
            $data['user_details']->p_country = ($country)?$country->name:'';

            $country = State::where('id',$data['user_details']->p_state)->first();
            $data['user_details']->p_state = ($country)?$country->name:'';

            $country = City::where('id',$data['user_details']->p_city)->first();
            $data['user_details']->p_city = ($country)?$country->name:'';

            $country = Country::where('id',$data['user_details']->c_country)->first();
            $data['user_details']->c_country = ($country)?$country->name:'';

            $country = State::where('id',$data['user_details']->c_state)->first();
            $data['user_details']->c_state = ($country)?$country->name:'';

            $country = City::where('id',$data['user_details']->c_city)->first();
            $data['user_details']->c_city = ($country)?$country->name:'';
        }

        $attendance = DB::table('user_time_sheets')
                ->selectRaw("
                    MONTH(sheet_date) as month_no,
                    MONTHNAME(sheet_date) as month_name,
                    ROUND(
                        (COUNT(*) / DAY(LAST_DAY(sheet_date))) * 100,
                        0
                    ) as attendance_percent
                ")
                ->whereYear('sheet_date', date('Y'))
                ->groupByRaw('MONTH(sheet_date), MONTHNAME(sheet_date)')
                ->orderBy('month_no')
                ->get();

        $data['labels'] = $attendance->pluck('month_name');
        $data['values'] = $attendance->pluck('attendance_percent');
        
        return view('dashboard/user',$data);
    }

    public function project(Request $request){

        $project_id = $request->project_id;
        $type = $request->type;

        $data = [];
        $data['type'] = $type;

        $data['project_detail'] = Project_user::select(['projects.*','products.name as product_name','products.icon as product_icon','clients.title as client_title','clients.first_name as client_first_name','clients.middle_name as client_middle_name','clients.last_name as client_last_name','project_users.id as project_user_id'])
                            ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->leftJoin('clients', 'clients.id', '=', 'projects.project_client_name')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('project_users.user_id',session()->get('pmz_user_id'))
                            ->where('project_users.status',0)
                            ->where('project_users.project_id',$project_id)
                            ->first();

        $data['launch_country'] = Project_launch_countries::select(['countries.id','countries.name'])
                                        ->leftJoin('countries', 'countries.id', '=', 'project_launch_countries.country_id')
                                        ->where('project_launch_countries.project_id',$project_id)->get();
        $data['deployment_target'] = Project_deployment_target_user::select(['deployment_targets.id','deployment_targets.name'])
                                        ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_deployment_target_users.deployment_target_id')
                                        ->where('project_deployment_target_users.project_id',$project_id)->get();

        $data['scope_list'] = Project_scope::select(['project_scopes.*','project_versions.version_name','project_user_types.name as project_user_type_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_scopes.version_id')
                        ->leftJoin('project_user_types', 'project_user_types.id', '=', 'project_scopes.user_type_id')
                        ->where('project_scopes.project_id',$project_id)
                        ->orderBy('project_scopes.created_at','DESC')->get();

        $data['module_list'] = Project_module::select(['project_modules.*','project_versions.version_name','project_user_types.name as project_user_type_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_modules.version_id')
                        ->leftJoin('project_user_types', 'project_user_types.id', '=', 'project_modules.user_type_id')
                        ->where('project_modules.project_id',$project_id)->orderBy('project_modules.created_at','DESC')->get();

        $data['faq_list'] = Project_faq::select(['project_faqs.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_faqs.version_id')
                        ->where('project_faqs.project_id',$project_id)->orderBy('project_faqs.created_at','DESC')->get();
        $data['version_list'] = Project_version::where('project_id',$project_id)->where('status',1)->orderBy('version_name','ASC')->get();
        $data['project_nda'] = Project_nda::where('project_id',$project_id)->where('status',1)->first();

        $version_detail = Project_version::where('project_id',$project_id)->where('status',1)->where('is_default',1)->first();
        $data['default_version_id'] = "";
        $data['project_id'] = $project_id;
        if($version_detail){
            $data['default_version_id'] = $version_detail->id;
        }

        return view('dashboard/project',$data);
    }

    public function project_accept(Request $request){
        $id = $request->id;

        $loginCheck = Project_user::where('id',$request->id)->first();
        // dd($loginCheck);
        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project accept successfully.');
        return redirect()->route('dashboard.user');
    }

    public function add_faq(Request $request){
        $saveData = [];
        $saveData['q_user_id'] = session()->get('pmz_user_id');
        $saveData['project_id'] = $request->project_id;
        $saveData['version_id'] = $request->version_id;
        $saveData['question'] = $request->question;
        $saveData['status'] = 1;
        Project_faq::create($saveData);

        toastr()->success('Project faq added successfully.');
        return back()->withInput();
    }

    public function company(){
        $data = [];
        $year = date('Y');
        $data['start_date'] = $year.'-04-01';
        $data['end_date'] = ($year+1).'-03-31';
        $data['total_project'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC')->get();
        $data['pending_leave_application'] = User_leave::where('company_id',session()->get('pmz_user_company_id'))->where('status',2)->count();
        $data['total_branch'] = Branch::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['total_users'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('users.is_update',1)->where('users.is_verified',1)->where('users.status','!=',2)->count();
        $data['number_of_non_verified_user'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('users.is_update',1)->where('users.is_verified',0)->count();

        $data['company_activity'] = Company_activity::where('company_id',session()->get('pmz_user_company_id'))->get();

        $total_hour = 10;

        $holiday_detail = Holiday::select(['holidays.*','holiday_masters.name as title'])
                                ->leftJoin('holiday_masters', 'holiday_masters.id', '=', 'holidays.holiday_master_id')
                                ->where('holidays.status',1)->where('holidays.company_id',session()->get('pmz_user_company_id'))->get();
        $data['holiday_list'] = $holiday_detail;
        $data['total_holiday'] = 0;
        $data['total_weekend'] = $this->getYearWeekend($data['start_date'],$data['end_date']);
        $data['days'] = (int) $this->getDateDiffDay($data['start_date'],$data['end_date']);
        foreach($holiday_detail as $key=>$value){
            // dd($value);
            $t_start = strtotime($value->t_start);
            $t_end = strtotime($value->t_end);

            $secs = $t_end - $t_start;

            $days = ($secs) / 86400;

            $data['total_holiday'] = $data['total_holiday'] + $days+1;
        }

        $user_leave_detial = User_leave::where('user_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        $data['total_leave_hour'] = 0;
        foreach($user_leave_detial as $value){
            // dd($value);
            if($value->leave_type == 1){
                $t_start = strtotime($value->from_date);
                $t_end = strtotime($value->to_date);

                $secs = $t_end - $t_start;

                $days = ($secs) / 86400;

                $data['total_leave_hour'] = $data['total_leave_hour'] + (($days+1) * $total_hour);
            }else{
                $data['total_leave_hour'] = $data['total_leave_hour'] + $value->leave_hours;
            }
        }

        $data['total_works'] = ($data['days'] - $data['total_holiday'] - $data['total_weekend']) * $total_hour;
        
        $timesheet_detial = User_time_sheet::where('sheet_date','>=',$data['start_date'])->where('sheet_date','<=',$data['end_date'])->where('company_id',session()->get('pmz_user_company_id'))->get();

        $total_hour = 0;
        $total_minute = 0;
        foreach($timesheet_detial as $value){
            $total_hour = $total_hour + $value->hours;
            $total_minute = $total_minute + $value->minutes;
        }

        $total_hour = $total_hour + (int) ($total_minute/60);
        $total_minute = ($total_minute%60);

        $data['total_hour'] = $total_hour;
        $data['total_minute'] = $total_minute;
        // dd($data)total_works;

        return view('dashboard/company',$data);
    }

    public function super(){
        $data = [];
        $data['total_verified_company'] = Company::where('companies.is_update',1)->where('companies.is_verified',0)->count();
        $data['total_panding_company'] = Company::where('companies.is_update',0)->where('companies.is_verified',0)->count();
        $data['total_company'] = Company::where('companies.is_update',1)->where('companies.is_verified',1)->count();
        return view('dashboard/super_admin',$data);
    }

    public function list(){
        return view('admin.list');
    }
    
}
