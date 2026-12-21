<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Sub_goal;
use App\Models\Project_module;
use App\Models\Project_test_case;
use App\Models\Goal;
use App\Models\Project_user_type;
use App\Models\Project_version;
use App\Models\Project_rnd_user;
use App\Models\Project_issue;
use App\Models\Project_change_request;
use App\Models\User_role_user_role_type;
use App\Models\User_role_type;
use App\Models\Role_responsibility;
use App\Models\User_role_responsibility;
use App\Models\User_role;
use App\Models\Role_metric;


class CommonController extends Controller
{

    public function state(Request $request){
        $country_id = $request->country_id;
        $data = [];
        $data['result'] = State::where('country_id',$country_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function user(Request $request){
        $company_id = $request->company_id;
        $data = [];
        $data['result'] = User::where('company_id',$company_id)->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        echo json_encode($data);
    }
    
    public function user_type(Request $request){
        $version_id = $request->version_id;
        $data = [];
        $data['result'] = Project_user_type::where('version_id',$version_id)->where('status',1)->get();
        echo json_encode($data);
    }
    
    public function city(Request $request){
        $state_id = $request->state_id;
        $data = [];
        $data['result'] = City::where('state_id',$state_id)->where('status',1)->get();
        echo json_encode($data);
    }
    
    public function goal_list(Request $request){
        $financial_year_id = $request->financial_year_id;
        $data = [];
        $data['result'] = Goal::where('company_id',session()->get('pmz_user_company_id'))->where('financial_year_id',$financial_year_id)->where('status',1)->get();
        echo json_encode($data);
    }
    
    public function sub_goal_list(Request $request){
        $goal_id = $request->goal_id;
        $data = [];
        $data['result'] = Sub_goal::where('company_id',session()->get('pmz_user_company_id'))->where('goal_id',$goal_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function modules_list(Request $request){
        $version_id = $request->version_id;
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_module::where('version_id',$version_id)->where('project_id',$project_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function version_list(Request $request){
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_version::where('project_id',$project_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function rnd_list(Request $request){
        $project_id = $request->project_id;
        $version_id = $request->version_id;
        $module_id = $request->module_id;
        $data = [];
        $data['result'] = Project_rnd_user::select(['project_rnds.*','project_rnd_users.id as project_rnd_user_id'])->leftJoin('project_rnds', 'project_rnd_users.project_rnd_id', '=', 'project_rnds.id')->where('project_rnds.project_id',$project_id)->where('project_rnds.version_id',$version_id)->where('project_rnds.module_id',$module_id)->get();
        echo json_encode($data);
    }

    public function issue_list(Request $request){
        $project_id = $request->project_id;
        $version_id = $request->version_id;
        $module_id = $request->module_id;
        $data = [];
        $data['result'] = Project_issue::select(['project_issues.*'])->where('project_issues.project_id',$project_id)->where('project_issues.version_id',$version_id)->where('project_issues.modules_id',$module_id)->get();
        echo json_encode($data);
    }

    public function issue_version_list(Request $request){
        $project_id = $request->project_id;
        $version_id = $request->version_id;
        $data = [];
        $data['result'] = Project_issue::select(['project_issues.*'])->where('project_issues.project_id',$project_id)->where('project_issues.version_id',$version_id)->get();
        echo json_encode($data);
    }

    public function change_request_list(Request $request){
        $project_id = $request->project_id;
        $version_id = $request->version_id;
        $module_id = $request->module_id;
        $data = [];
        $data['result'] = Project_change_request::select(['project_change_requests.*'])->where('project_change_requests.project_id',$project_id)->where('project_change_requests.version_id',$version_id)->where('project_change_requests.modules_id',$module_id)->get();
        echo json_encode($data);
    }

    public function developent_list(Request $request){
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_version::where('project_id',$project_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function test_case_list(Request $request){
        $version_id = $request->version_id;
        $project_id = $request->project_id;
        $modules_id = $request->modules_id;
        $data = [];
        $data['result'] = Project_test_case::where('version_id',$version_id)->where('project_id',$project_id)->where('modules_id',$modules_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function test_case_version_list(Request $request){
        $version_id = $request->version_id;
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_test_case::where('version_id',$version_id)->where('project_id',$project_id)->where('status',1)->get();
        echo json_encode($data);
    }

    public function user_role_type_list(Request $request){
        $user_id = $request->user_id;
        $data = [];
        $data['result'] = [];

        $user_detail = User::where('id',$user_id)->first();

        if($user_detail){
            $data['result'] = Role_responsibility::select(['role_responsibilities.*','user_role_types.name as name'])
                                ->leftJoin('user_role_types', 'user_role_types.id', '=', 'role_responsibilities.user_role_type_id')
                                ->where('user_role_id',$user_detail->role_id)->get();
        }

        echo json_encode($data);
    }

    public function user_role_detail_list(Request $request){

        $user_role_type_ids = explode(',',$request->user_role_type_id);
        $data = [];
        $data['result'] = Role_responsibility::select(['role_responsibilities.*'])
                                ->whereIn('role_responsibilities.user_role_type_id',$user_role_type_ids)->get();
        echo json_encode($data);
    }

    public function user_role_responsibilities_list(Request $request){
        $user_role_id = $request->role_id;
        $data = [];
        $data['user_role'] = User_role::where('id',$user_role_id)->first();

        $data['user_role_user_role_type'] = User_role_user_role_type::select(['user_role_user_role_types.*','role_categories.name as user_role_type_name'])
                            ->leftJoin('role_categories', 'role_categories.id', '=', 'user_role_user_role_types.user_role_type_id')
                            ->where('user_role_id',$user_role_id)
                            ->orderBy('role_categories.id','ASC')->get();
        $role_responsibility_id = [];
        foreach($data['user_role_user_role_type'] as $key =>$value){
            $data['user_role_user_role_type'][$key]->responsibility = User_role_responsibility::select(['user_role_responsibilities.id','role_responsibilities.name','role_responsibilities.description','role_responsibilities.id as role_responsibility_id'])
                            ->leftJoin('role_responsibilities', 'role_responsibilities.id', '=', 'user_role_responsibilities.user_role_detail_id')
                            ->where('user_role_id',$user_role_id)
                            ->where('role_responsibilities.user_role_type_id',$value->user_role_type_id)
                            ->get();
            foreach($data['user_role_user_role_type'][$key]->responsibility as $val){
                array_push($role_responsibility_id,$val->role_responsibility_id);
            }
        }

        $data['role_metric'] = empty($role_responsibility_id)
            ? []
            : Role_metric::select(['role_metrics.*'])
                            ->whereIn('role_responsibility_id',$role_responsibility_id)
                            ->orderBy('role_metrics.id','ASC')->get();
        return response(json_encode($data), 200);
    }
    
}
