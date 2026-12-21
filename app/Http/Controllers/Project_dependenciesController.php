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
use App\Models\Project_dependencie;
use App\Models\Project_version;
use App\Models\Project_role;

class Project_dependenciesController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_dependencie::select(['project_dependencies.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_dependencies.version_id')
                        ->where('project_dependencies.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_dependencies.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_dependencies.name',
            'project_dependencies.description',
            'project_dependencies.link',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_dependencies.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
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
        
        return view('project.dependencie',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_dependencie::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['link'] = $request->link;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['version_id'] = $request->version_id;
            $project_version->update($saveData);

            toastr()->success('Project dependencie updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['link'] = $request->link;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            Project_dependencie::create($saveData);

            toastr()->success('Project dependencie added successfully.');
        }
        return back()->withInput();
    }

    public function completed(Request $request){
        $input = $request->all();

        $project_version = Project_dependencie::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['is_completed'] = 1;
            $saveData['completed_date'] = $request->completed_date;
            $project_version->update($saveData);

            toastr()->success('Project dependencie completed successfully.');
        }
        return back()->withInput();
    }

    public function uncompleted(Request $request){
        $input = $request->all();

        $project_version = Project_dependencie::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['is_completed'] = 0;
            $project_version->update($saveData);

            toastr()->success('Project dependencie uncompleted successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_dependencie::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project dependencie status change successfully.');
        return back()->withInput();
    }
    
}
