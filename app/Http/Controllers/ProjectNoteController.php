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
use App\Models\Project_note;
use App\Models\Project_note_user;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectNoteController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_note::select(['project_notes.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_notes.version_id')
                        ->where('project_notes.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_notes.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_notes.note_text',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_notes.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
        $data['freelancer_user'] = [];
        foreach($data['list'] as $key=>$value){
            $value->users = Project_note_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_note_users.user_id', '=', 'users.id')->where('project_note_id',$value->id)->get();
        }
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
        
        return view('project.notes',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_note::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['note_text'] = $request->note_text;
            $project_version->update($saveData);

            toastr()->success('Project notes updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['note_text'] = $request->note_text;
            $saveData['status'] = 1;

            $project_module = Project_note::create($saveData);
            if($request->users){
                foreach ($request->users as $key => $value) {
                    $insertData = [];
                    $insertData['user_id'] = $value;
                    $insertData['project_note_id'] = $project_module->id;
                    $insertData['project_id'] = $request->project_id;
                    Project_note_user::create($insertData);
                }
            }

            toastr()->success('Project notes added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_note::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project notes status change successfully.');
        return back()->withInput();
    }

    public function assign_user(Request $request){
        $input = $request->all();
        // dd($input);
        $project_id = isset($input['project_id'])?$input['project_id']:'';
        $project_note_id = isset($input['project_note_id'])?$input['project_note_id']:'';

        Project_note_user::where('project_id',$project_id)->where('project_note_id',$project_note_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'project_id' || $key == 'project_note_id'){

            }else{
                $insertData = [
                    "project_id"=>$project_id,
                    "project_note_id"=>$project_note_id,
                    "user_id"=>$val
                ];
                Project_note_user::insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
    
}
