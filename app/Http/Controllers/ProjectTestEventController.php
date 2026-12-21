<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use DB;

use App\Models\Project;
use App\Models\User;
use App\Models\Project_user;
use App\Models\Project_version;
use App\Models\Project_test_event;
use App\Models\Project_role;
use App\Models\Project_deployment_target_user;
use App\Models\Project_test_event_module;

class ProjectTestEventController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_test_event::select(['project_test_events.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_test_events.version_id')
                        ->where('project_test_events.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_test_events.version_id',$request->version_id);
        }
        $query->orderBy('project_test_events.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_test_events.title', 'project_test_events.description', 'project_versions.version_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();

        $data['platform_list'] = Project_deployment_target_user::select(['deployment_targets.id','deployment_targets.name'])->leftJoin('deployment_targets', 'project_deployment_target_users.deployment_target_id', '=', 'deployment_targets.id')->where('company_id',session()->get('pmz_user_company_id'))->where('project_deployment_target_users.project_id',$request->project_id)->get();

        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;

        $version_detail = Project_version::where('project_id',$request->project_id)->where('status',1)->where('is_default',1)->first();
        $data['default_version_id'] = "";
        if($version_detail){
            $data['default_version_id'] = $version_detail->id;
        }

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }
        
        return view('project.test_event',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_test_event::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['type_id'] = $request->type_id;
            $saveData['platform_id'] = $request->platform_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $project_version->update($saveData);

            $module = $request->module;

            Project_test_event_module::where('project_test_event_id',$request->id)->delete();
            $insertData = [];
            $insertData['project_test_event_id'] = $request->id;
            foreach ($module as $key => $value) {
                $insertData['module_id'] = $key;
                Project_test_event_module::create($insertData);
            }

            toastr()->success('Project test event updated successfully.');
        }else{

            $saveData = [];

            $saveData['version_id'] = $request->version_id;
            $saveData['type_id'] = $request->type_id;
            $saveData['platform_id'] = $request->platform_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;

            // dd($saveData);
            $project_test_event = Project_test_event::create($saveData);

            $module = $request->module;
            $insertData = [];
            $insertData['project_test_event_id'] = $project_test_event->id;
            foreach ($module as $key => $value) {
                $insertData['module_id'] = $key;
                Project_test_event_module::create($insertData);
            }

            toastr()->success('Project test event added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_test_event::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project test event status change successfully.');
        return back()->withInput();
    }
    
}
