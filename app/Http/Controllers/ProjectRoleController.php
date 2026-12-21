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
use App\Models\Project_role;
use App\Models\Role;
use App\Models\Project_version;

class ProjectRoleController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_role::select(['project_roles.*','users.title','users.first_name','users.middle_name','users.last_name','roles.role_name','project_versions.version_name'])
                ->leftJoin('roles', 'project_roles.role_id', '=', 'roles.id')
                ->leftJoin('users', 'project_roles.user_id', '=', 'users.id')
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_roles.version_id')
                ->where('project_roles.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_roles.version_id',$request->version_id);
        }
        $query->orderBy('project_roles.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_versions.version_name', 'roles.role_name', 'users.first_name', 'users.last_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['role_list'] = Role::where('status',1)->get();
        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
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
        
        return view('project.roles',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_role::where('id',$request->id)->first();
        // dd($project_version);
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['role_id'] = $request->role_id;
            $saveData['user_id'] = $request->user_id;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('Project role updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['role_id'] = $request->role_id;
            $saveData['user_id'] = $request->user_id;
            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['status'] = 1;
            Project_role::create($saveData);

            toastr()->success('Project role added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_role::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project role status change successfully.');
        return back()->withInput();
    }
    
}
