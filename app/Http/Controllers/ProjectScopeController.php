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
use App\Models\Project_scope;
use App\Models\Project_role;
use App\Models\Project_user_type;

class ProjectScopeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_scope::select(['project_scopes.*','project_versions.version_name','project_user_types.name as project_user_type_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_scopes.version_id')
                        ->leftJoin('project_user_types', 'project_user_types.id', '=', 'project_scopes.user_type_id')
                        ->where('project_scopes.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_scopes.version_id',$request->version_id);
        }
        $query->orderBy('project_scopes.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_scopes.title', 'project_scopes.description', 'project_versions.version_name', 'project_user_types.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['version_list'] = Project_version::where('project_id',$request->project_id)->where('status',1)->orderBy('version_name','ASC')->get();
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['user_type_list'] = [];

        $version_detail = Project_version::where('project_id',$request->project_id)->where('status',1)->where('is_default',1)->first();
        $data['default_version_id'] = "";
        if($version_detail){
            $data['default_version_id'] = $version_detail->id;

            $data['user_type_list'] = Project_user_type::where('version_id',$version_detail->id)->where('status',1)->get();
        }

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }
        
        return view('project.scope',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_scope::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];

            if ($image = $request->file('file')){
                $saveData['file'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/scopes');
                $image->move($destinationPath, $saveData['file']);
            }
            $saveData['version_id'] = $request->version_id;
            $saveData['user_type_id'] = $request->user_type_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('Project scope updated successfully.');
        }else{

            $saveData = [];

            if ($image = $request->file('file')){
                $saveData['file'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/scopes');
                $image->move($destinationPath, $saveData['file']);
            }

            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['version_id'] = $request->version_id;
            $saveData['user_type_id'] = $request->user_type_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            Project_scope::create($saveData);

            toastr()->success('Project scope added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_scope::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project scope status change successfully.');
        return back()->withInput();
    }
    
}
