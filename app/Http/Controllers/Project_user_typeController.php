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
use App\Models\Project_user_type;
use App\Models\Project_version;
use App\Models\Project_role;
use App\Models\Project_deployment_target_user;

class Project_user_typeController extends Controller
{

    public function list(Request $request){
        $data = [];

        $query = Project_user_type::select(['project_user_types.*','deployment_targets.name as deployment_target_name','project_versions.version_name'])
                                ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_user_types.deploymant_target_id')
                                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_user_types.version_id')
                                ->where('project_user_types.project_id',$request->project_id)->orderBy('project_user_types.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'project_user_types.status', $request);
        $search = $this->applyTableSearch($query, ['project_user_types.name', 'project_versions.version_name', 'deployment_targets.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;

        $data['deployment_target_list'] = Project_deployment_target_user::select(['deployment_targets.*'])
                                ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_deployment_target_users.deployment_target_id')
                                ->where('project_deployment_target_users.project_id',$request->project_id)
                                ->get();

        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();

        $version_detail = Project_version::where('project_id',$request->project_id)->where('status',1)->where('is_default',1)->first();
        $data['default_version_id'] = "";
        if($version_detail){
            $data['default_version_id'] = $version_detail->id;
        }

        $data['project_id'] = $request->project_id;

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }
        return view('project.user',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_user_type::where('id',$request->nda_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->nda_name;
            $saveData['deploymant_target_id'] = $request->deploymant_target_id;
            $project_version->update($saveData);

            toastr()->success('Project nda updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->nda_name;
            $saveData['deploymant_target_id'] = $request->deploymant_target_id;
            $saveData['status'] = 1;
            Project_user_type::create($saveData);

            toastr()->success('Project nda added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_user_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project nda status change successfully.');
        return back()->withInput();
    }
    
}
