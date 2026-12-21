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
use App\Models\Project_rnd;
use App\Models\Project_rnd_user;
use App\Models\Project_rnd_log;
use App\Models\Project_role;

class ProjectRndController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_rnd::select(['project_rnds.*','project_versions.version_name','project_modules.name as modules_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_rnds.version_id')
                        ->leftJoin('project_modules', 'project_modules.id', '=', 'project_rnds.module_id')
                        ->where('project_rnds.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_rnds.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_rnds.title',
            'project_rnds.description',
            'project_versions.version_name',
            'project_modules.name',
        ], $request);
        $data['list'] = $query->orderBy('project_rnds.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
        $data['freelancer_user'] = [];

        foreach($data['list'] as $key=>$value){
            $value->users = Project_rnd_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_rnd_users.user_id', '=', 'users.id')->where('project_rnd_id',$value->id)->get();
        }
        
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();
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
        
        return view('project.rnd',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_rnd::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['module_id'] = $request->module_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $project_version->update($saveData);

            toastr()->success('Project rnd updated successfully.');
        }else{

            $saveData = [];

            $saveData['version_id'] = $request->version_id;
            $saveData['module_id'] = $request->module_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;

            // dd($saveData);
            Project_rnd::create($saveData);

            toastr()->success('Project rnd added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_rnd::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project rnd status change successfully.');
        return back()->withInput();
    }

    public function log(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_rnd_log::where('id',$request->project_rnd_log_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['module_id'] = $request->module_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $project_version->update($saveData);

            toastr()->success('Project rnd updated successfully.');
        }else{

            $saveData = [];
            $saveData['project_rnd_id'] = $request->project_rnd_id;
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;

            // dd($saveData);
            Project_rnd_log::create($saveData);

            toastr()->success('Project rnd added successfully.');
        }
        return back()->withInput();
    }

    public function log_list(Request $request){
        $project_rnd_id = $request->project_rnd_id;
        $data = [];
        $data['result'] = Project_rnd_log::select(['project_rnd_logs.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                ->leftJoin('users', 'project_rnd_logs.user_id', '=', 'users.id')
                ->where('project_rnd_id',$project_rnd_id);

        if(session()->get('pmz_user_type') == 'user'){
            $data['result'] = $data['result']->where('project_rnd_logs.user_id',session()->get('pmz_user_id'));
        }

        $data['result'] = $data['result']->get();
        echo json_encode($data);
    }



    public function assign_user(Request $request){
        $input = $request->all();
        $project_rnd_id = isset($input['project_rnd_id'])?$input['project_rnd_id']:'';

        Project_rnd_user::where('project_rnd_id',$project_rnd_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'project_rnd_id'){

            }else{
                $insertData = [
                    "project_rnd_id"=>$project_rnd_id,
                    "user_id"=>$val
                ];
                Project_rnd_user::create($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
    
}
