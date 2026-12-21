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
use App\Models\Project_task;
use App\Models\Project_module;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectTaskController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_task::select(['project_tasks.*','users.first_name','users.last_name','project_modules.name as module_name','project_versions.version_name'])->leftJoin('users', 'project_tasks.user_id', '=', 'users.id')->leftJoin('project_modules', 'project_modules.id', '=', 'project_tasks.project_module_id')->leftJoin('project_versions', 'project_versions.id', '=', 'project_tasks.version_id');

        if(session()->get('pmz_user_type') == 'company'){
            $query->where('project_tasks.company_id',session()->get('pmz_user_id'));
        }else{
            $query->where('project_tasks.user_id',session()->get('pmz_user_id'));
        }
        $search = $this->applyTableSearch($query, [
            'project_tasks.name',
            'project_tasks.description',
            'project_versions.version_name',
            'project_modules.name',
            'users.first_name',
            'users.last_name',
        ], $request);
        $data['list'] = $query->orderBy('project_tasks.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['module_list'] = Project_module::where('project_id',$request->project_id)->where('status',1)->get();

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
        
        return view('project.task',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_task::where('id',$request->id)->first();
        // dd($project_version);
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['project_module_id'] = $request->project_module_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['hours'] = $request->hours;
            $saveData['minute'] = $request->minute;
            $saveData['date'] = $request->date;
            $project_version->update($saveData);

            toastr()->success('Project task updated successfully.');
        }else{

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_module_id'] = $request->project_module_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['hours'] = $request->hours;
            $saveData['minute'] = $request->minute;
            $saveData['date'] = $request->date;
            $saveData['status'] = 1;
            Project_task::create($saveData);

            toastr()->success('Project task added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_task::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project task status change successfully.');
        return back()->withInput();
    }

    
    public function delete(Request $request){
        $id = $request->id;
        Project_task::where('id',$id)->delete();
        toastr()->success('Project task deleted successfully.');
        return back()->withInput();
    }
    
}
