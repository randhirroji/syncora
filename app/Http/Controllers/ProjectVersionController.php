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
use App\Models\Project_role;

class ProjectVersionController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_version::where('project_id',$request->project_id)->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['version_name', 'description'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['project_id'] = $request->project_id;

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }

        return view('project.version',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        if($request->is_default){
            Project_version::where('company_id',session()->get('pmz_user_company_id'))->update(['is_default'=>0]);
        }
        
        $project_version = Project_version::where('id',$request->version_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_name'] = $request->version_name;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['hours_allocated'] = $request->hours_allocated;
            $saveData['description'] = $request->description;
            $saveData['is_default'] = ($request->is_default)?1:0;
            $project_version->update($saveData);

            toastr()->success('Project version updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_name'] = $request->version_name;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['hours_allocated'] = $request->hours_allocated;
            $saveData['description'] = $request->description;
            $saveData['is_default'] = ($request->is_default)?1:0;
            $saveData['status'] = 1;
            Project_version::create($saveData);

            toastr()->success('Project version added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_version::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project version status change successfully.');
        return back()->withInput();
    }
    
}
