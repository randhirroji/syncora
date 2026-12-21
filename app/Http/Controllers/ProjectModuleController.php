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
use App\Models\Module;
use App\Models\User;
use App\Models\Project_user;
use App\Models\Project_module;
use App\Models\Project_module_user;
use App\Models\Project_version;
use App\Models\Project_role;
use App\Models\Project_user_type;

class ProjectModuleController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_module::select(['project_modules.*','project_versions.version_name','project_user_types.name as project_user_type_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_modules.version_id')
                        ->leftJoin('project_user_types', 'project_user_types.id', '=', 'project_modules.user_type_id')
                        ->where('project_modules.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_modules.version_id',$request->version_id);
        }
        $query->orderBy('project_modules.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_modules.name', 'project_versions.version_name', 'project_user_types.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['module_list'] = Module::where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
        $data['freelancer_user'] = [];
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();
        // dd($data);
        foreach($data['list'] as $key=>$value){
            $data['list'][$key]->users = Project_module_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_module_users.user_id', '=', 'users.id')->where('project_module_id',$value->id)->get();
        }

        $version_detail = Project_version::where('project_id',$request->project_id)->where('status',1)->where('is_default',1)->first();
        $data['default_version_id'] = "";
        $data['user_type_list'] = [];
        if($version_detail){
            $data['default_version_id'] = $version_detail->id;

            $data['user_type_list'] = Project_user_type::where('version_id',$version_detail->id)->where('status',1)->get();
        }

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }
        
        return view('project.modules',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_module::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['user_type_id'] = $request->user_type_id;
            $saveData['module_id'] = $request->module_id;
            if($request->module_id){
                $module_detail = Module::where('id',$request->module_id)->first();

                $saveData['name'] = $module_detail->module_name;
            }else{
                $saveData['name'] = $request->name;
            }
            
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['total_hours'] = $request->total_hours;
            $project_version->update($saveData);

            toastr()->success('Project module updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['user_type_id'] = $request->user_type_id;
            $saveData['module_id'] = $request->module_id;
            if($request->module_id){
                $module_detail = Module::where('id',$request->module_id)->first();

                $saveData['name'] = $module_detail->module_name;
            }else{
                $saveData['name'] = $request->name;
            }
            $saveData['project_id'] = $request->project_id;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['total_hours'] = $request->total_hours;
            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['status'] = 1;
            // dd($saveData);
            $project_module = Project_module::create($saveData);
            if($request->users){
                foreach ($request->users as $key => $value) {
                    $insertData = [];
                    $insertData['user_id'] = $value;
                    $insertData['project_module_id'] = $project_module->id;
                    $insertData['project_id'] = $request->project_id;
                    Project_module_user::create($insertData);
                }
            }

            toastr()->success('Project module added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_module::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project module status change successfully.');
        return back()->withInput();
    }

    public function assign_user(Request $request){
        $input = $request->all();
        // dd($input);
        $project_id = isset($input['project_id'])?$input['project_id']:'';
        $project_module_id = isset($input['project_module_id'])?$input['project_module_id']:'';

        Project_module_user::where('project_id',$project_id)->where('project_module_id',$project_module_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'project_id' || $key == 'project_module_id'){

            }else{
                $insertData = [
                    "project_id"=>$project_id,
                    "project_module_id"=>$project_module_id,
                    "user_id"=>$val
                ];
                Project_module_user::insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
    
}
