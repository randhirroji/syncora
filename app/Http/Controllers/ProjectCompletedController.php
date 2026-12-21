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
use App\Models\Project_completion;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectCompletedController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_completion::select(['project_completions.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                        ->leftJoin('users', 'project_completions.user_id', '=', 'users.id')
                        ->where('project_completions.project_id',$request->project_id)->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_completions.title', 'project_completions.link', 'users.first_name', 'users.last_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        $data['project_id'] = $request->project_id;
        $data['project_details'] = Project::where('id',$data['project_id'])->first();
        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

        $data['role_id'] = "";

        if($project_role){
            $data['role_id'] = $project_role->role_id;
        }

        $data['open_is_add'] = 1;

        if(session()->get('pmz_user_type') == 'company'){
            $data['open_is_add'] = 0;
        }else{
            $project_completion = Project_completion::where('project_id',$request->project_id)->where('user_id',session()->get('pmz_user_id'))->first();
            if($project_completion){
                $data['open_is_add'] = 0;
            }
        }
            
        return view('project.completed',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_completion::where('id',$request->nda_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['link'] = $request->link;
            $project_version->update($saveData);

            toastr()->success('Project completed updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['link'] = $request->link;
            $saveData['status'] = 1;
            Project_completion::create($saveData);

            toastr()->success('Project completed added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_completion::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project completed status change successfully.');
        return back()->withInput();
    }

    public function completed(Request $request){

        $loginCheck = Project::where('id',$request->project_id)->first();
        // dd($loginCheck);
        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Project completed successfully.');
        return back()->withInput();
    }
    
}
