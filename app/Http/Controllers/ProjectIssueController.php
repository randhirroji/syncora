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
use App\Models\Project_issue_comment;
use App\Models\Project_issue;
use App\Models\Project_deployment_target_user;
use App\Models\Project_version;
use App\Models\Project_role;
use App\Models\Project_change_request;

class ProjectIssueController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_issue::select(['project_issues.*','users.title','users.first_name','users.middle_name','users.last_name','deployment_targets.name','project_versions.version_name','project_modules.name as modules_name','project_test_cases.title as test_case_name'])
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_issues.version_id')
                ->leftJoin('project_modules', 'project_modules.id', '=', 'project_issues.modules_id')
                ->leftJoin('project_test_cases', 'project_test_cases.id', '=', 'project_issues.test_case_id')
                ->leftJoin('users', 'project_issues.assign_user_id', '=', 'users.id')
                ->leftJoin('project_deployment_target_users', 'project_deployment_target_users.id', '=', 'project_issues.deployment_target_id')
                ->leftJoin('deployment_targets', 'project_issues.deployment_target_id', '=', 'deployment_targets.id')
                ->where('project_issues.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_issues.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_issues.title',
            'project_issues.details',
            'project_versions.version_name',
            'project_modules.name',
            'project_test_cases.title',
            'deployment_targets.name',
            'users.first_name',
            'users.last_name',
        ], $request);
        $data['list'] = $query->orderBy('project_issues.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        

        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();

        $data['deployment_target_list'] = Project_deployment_target_user::select(['deployment_targets.id','deployment_targets.name'])->leftJoin('deployment_targets', 'project_deployment_target_users.deployment_target_id', '=', 'deployment_targets.id')->where('company_id',session()->get('pmz_user_company_id'))->where('project_deployment_target_users.project_id',$request->project_id)->get();
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();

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
        
        // dd($data['deployment_target_list']);
        return view('project.issues',$data);
    }

    public function save(Request $request){
        $validatedData = Validator::make($request->all(), [
            'title' => 'required',
            'project_id' => 'required'
        ]);

        if ($validatedData->fails()) {
            toastr()->error('Title and Project are required.');
            return back()->withErrors($validatedData)->withInput();
        }

        $input = $request->all();
        // dd($input);
        $project_version = Project_issue::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['test_case_id'] = $request->test_case_id;
            $saveData['title'] = $request->title;
            $saveData['details'] = $request->details;
            $saveData['steps'] = $request->steps;
            $saveData['deployment_target_id'] = $request->deployment_target_id;
            $saveData['priority'] = $request->priority;
            $saveData['image_link'] = $request->image_link;
            $saveData['assign_user_id'] = $request->assign_user_id;
            $project_version->update($saveData);

            toastr()->success('Project issues updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['test_case_id'] = $request->test_case_id;
            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['details'] = $request->details;
            $saveData['steps'] = $request->steps;
            $saveData['deployment_target_id'] = $request->deployment_target_id;
            $saveData['priority'] = $request->priority;
            $saveData['image_link'] = $request->image_link;
            $saveData['assign_user_id'] = $request->assign_user_id;
            $saveData['status'] = 1;
            // dd($saveData);
            $project_issue = Project_issue::create($saveData);

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['project_issue_id'] = $project_issue->id;
            $saveData['description'] = $request->title;
            $saveData['assigned_to'] = $request->assign_user_id;
            $saveData['status'] = 1;
            $saveData['created_by'] = session()->get('pmz_user_id');

            Project_issue_comment::create($saveData);

            toastr()->success('Project issues added successfully.');
        }
        return back()->withInput();
    }

    public function assign(Request $request){
        $validatedData = $request->validate([
                            'comment' => 'required'
                        ]);
        $saveData = [];
        $saveData['project_id'] = $request->project_id;
        $saveData['project_issue_id'] = $request->issue_id;
        $saveData['description'] = $request->comment;
        $saveData['assigned_to'] = $request->comment_user_id;
        $saveData['status'] = $request->comment_status;
        $saveData['created_by'] = session()->get('pmz_user_id');

        Project_issue_comment::create($saveData);

        $project_version = Project_issue::where('id',$request->issue_id)->first();
        if($project_version){
            $saveData = [];
            $saveData['status'] = $request->comment_status;
            $saveData['assign_user_id'] = $request->comment_user_id;
            $project_version->update($saveData);
        }
    
        toastr()->success('Project issues added successfully.');
        return back()->withInput();
    }

    public function assign_list(Request $request){
        $issue_id = $request->issue_id;
        $data = [];
        $data['result'] = Project_issue_comment::select(['project_issue_comments.*','users.first_name','users.last_name'])
                ->leftJoin('users', 'project_issue_comments.assigned_to', '=', 'users.id')
                ->where('project_issue_id',$issue_id)->get();
        echo json_encode($data);
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_issue::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project issues status change successfully.');
        return back()->withInput();
    }

    public function move(Request $request){
        $project_id = $request->move_project_id;
        $issue_id = $request->move_issue_id;


        $project_issue = Project_issue::where('id',$issue_id)->where('project_id',$project_id)->first();

        if($project_issue){

            $saveData = [];
            $saveData['version_id'] = $project_issue->version_id;
            $saveData['modules_id'] = $project_issue->modules_id;
            $saveData['test_case_id'] = $project_issue->test_case_id;
            $saveData['created_by'] = $project_issue->created_by;
            $saveData['project_id'] = $project_issue->project_id;
            $saveData['title'] = $project_issue->title;
            $saveData['details'] = $project_issue->details;
            $saveData['steps'] = $project_issue->steps;
            $saveData['deployment_target_id'] = $project_issue->deployment_target_id;
            $saveData['priority'] = $project_issue->priority;
            $saveData['image_link'] = $project_issue->image_link;
            $saveData['assign_user_id'] = $project_issue->assign_user_id;
            $saveData['consumed_by'] = $request->consumed_by;
            $saveData['hours'] = $request->hours;
            $saveData['status'] = 1;
            // dd($saveData);
            Project_change_request::create($saveData);


            Project_issue::where('id',$issue_id)->delete();
            
            toastr()->success('Project issues successfully.');
            return back()->withInput();
        }
        return back()->withInput();
    }
    
}
