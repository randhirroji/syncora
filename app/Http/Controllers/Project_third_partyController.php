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
use App\Models\Project_third_party;
use App\Models\Project_role;

class Project_third_partyController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_third_party::select(['project_third_parties.*','project_versions.version_name','project_modules.name as modules_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_third_parties.version_id')
                        ->leftJoin('project_modules', 'project_modules.id', '=', 'project_third_parties.module_id')
                        ->where('project_third_parties.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_third_parties.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_third_parties.title',
            'project_third_parties.description',
            'project_third_parties.link',
            'project_versions.version_name',
            'project_modules.name',
        ], $request);
        $data['list'] = $query->orderBy('project_third_parties.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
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
        
        return view('project.third_party',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_third_party::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['module_id'] = $request->module_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $project_version->update($saveData);

            toastr()->success('Project third party updated successfully.');
        }else{

            $saveData = [];

            $saveData['version_id'] = $request->version_id;
            $saveData['module_id'] = $request->module_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $saveData['status'] = 1;

            // dd($saveData);
            Project_third_party::create($saveData);

            toastr()->success('Project third party added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_third_party::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project third party status change successfully.');
        return back()->withInput();
    }
    
}
