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
use App\Models\Project_deployment;
use App\Models\Project_deployment_user;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectDeploymentController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_deployment::select(['project_deployments.*','project_versions.version_name'])
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_deployments.version_id')
                ->where('project_deployments.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_deployments.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_deployments.title',
            'project_deployments.info',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_deployments.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        foreach($data['list'] as $key=>$value){
            $value->users = Project_deployment_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_deployment_users.user_id', '=', 'users.id')->where('project_deployment_id',$value->id)->get();
        }
        $data['user_list'] = Project_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
        $data['freelancer_user'] = [];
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
        
        return view('project.deployment',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_deployment::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['info'] = $request->info;
            $saveData['title'] = $request->title;
            $project_version->update($saveData);

            toastr()->success('Project version updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['info'] = $request->info;
            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['status'] = 1;
            $project_deployment = Project_deployment::create($saveData);

            if($request->users){
                foreach ($request->users as $key => $value) {
                    $insertData = [];
                    $insertData['user_id'] = $value;
                    $insertData['project_deployment_id'] = $project_deployment->id;
                    $insertData['project_id'] = $request->project_id;
                    Project_deployment_user::create($insertData);
                }
            }

            toastr()->success('Project version added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_deployment::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project deployment status change successfully.');
        return back()->withInput();
    }
    
}
