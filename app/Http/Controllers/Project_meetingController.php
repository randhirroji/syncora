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
use App\Models\Project_meeting;
use App\Models\Project_version;
use App\Models\Project_role;
use App\Models\Project_meeting_user;

class Project_meetingController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_meeting::select(['project_meetings.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_meetings.version_id')
                        ->where('project_meetings.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_meetings.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_meetings.name',
            'project_meetings.description',
            'project_meetings.link',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_meetings.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;


        foreach($data['list'] as $key=>$value){
            $value->users = Project_meeting_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_meeting_users.user_id', '=', 'users.id')->where('project_meeting_id',$value->id)->get();
        }
        
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();
        $data['user_list'] = Project_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$request->project_id)->where('users.is_update',1)->where('users.is_verified',1)->where('users.status',1)->get();
        $data['freelancer_user'] = [];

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
        
        return view('project.meeting',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_meeting::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->name;
            $saveData['link'] = $request->link;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['start_time'] = $request->start_time;
            $project_version->update($saveData);

            toastr()->success('Project meeting updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->name;
            $saveData['link'] = $request->link;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['start_time'] = $request->start_time;
            $saveData['status'] = 1;
            Project_meeting::create($saveData);

            toastr()->success('Project meeting added successfully.');
        }
        return back()->withInput();
    }

    public function assign_user(Request $request){
        $input = $request->all();
        // dd($input);
        $project_id = isset($input['project_id'])?$input['project_id']:'';
        $project_meeting_id = isset($input['project_meeting_id'])?$input['project_meeting_id']:'';

        Project_meeting_user::where('project_id',$project_id)->where('project_meeting_id',$project_meeting_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'project_id' || $key == 'project_meeting_id'){

            }else{
                $insertData = [
                    "project_id"=>$project_id,
                    "project_meeting_id"=>$project_meeting_id,
                    "user_id"=>$val
                ];
                Project_meeting_user::insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }

    public function save_answer(Request $request){
        $input = $request->all();

        $project_version = Project_meeting::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['a_user_id'] = session()->get('pmz_user_id');
            $saveData['answer'] = $request->answer;
            $project_version->update($saveData);

            toastr()->success('Project meeting answer updated successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_meeting::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project meeting status change successfully.');
        return back()->withInput();
    }
    
}
