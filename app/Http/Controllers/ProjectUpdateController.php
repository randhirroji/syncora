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
use App\Models\Project_update;
use App\Models\Deployment_target;
use App\Models\Project_version;
use App\Models\Check_list;
use App\Models\Project_role;

class ProjectUpdateController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_update::select(['project_updates.*','project_versions.version_name','deployment_targets.name as deployment_target_name','project_modules.name as module_name'])
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_updates.version_id')
                ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_updates.deployment_target_id')
                ->leftJoin('project_modules', 'project_modules.id', '=', 'project_updates.modules_id')
                ->where('project_updates.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_updates.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_updates.release_note',
            'project_updates.url',
            'project_updates.upload',
            'project_versions.version_name',
            'deployment_targets.name',
            'project_modules.name',
        ], $request);
        $data['list'] = $query->orderBy('project_updates.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        $data['deployment_target_list'] = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['check_list'] = Check_list::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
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
        
        return view('project.updates',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_update::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            if ($image = $request->file('upload')){
                $saveData['upload'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/updates');
                $image->move($destinationPath, $saveData['upload']);

                if($project_version->upload){
                    if (file_exists(public_path('uploads/updates/'.$project_version->upload))) {
                        unlink(public_path('uploads/updates/'.$project_version->upload));
                    }
                }
            }
            $saveData['version_id'] = $request->version_id;
            $saveData['deployment_target_id'] = $request->deployment_target_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['delivery_date'] = $request->delivery_date;
            $project_version->update($saveData);

            toastr()->success('Project updates updated successfully.');
        }else{

            $saveData = [];
            if ($image = $request->file('upload')){
                $saveData['upload'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/updates');
                $image->move($destinationPath, $saveData['upload']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['deployment_target_id'] = $request->deployment_target_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['delivery_date'] = $request->delivery_date;
            // $saveData['release_note'] = $request->release_note;
            // $saveData['url'] = $request->url;
            $saveData['status'] = 1;
            Project_update::create($saveData);

            toastr()->success('Project updates added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_update::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project updates status change successfully.');
        return back()->withInput();
    }

    public function update_list(Request $request){
        $perPage = $this->getPerPage($request);
        $query = Project_update::select(['project_updates.*','project_versions.version_name','deployment_targets.name as deployment_target_name','project_modules.name as module_name'])
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_updates.version_id')
                ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_updates.deployment_target_id')
                ->leftJoin('project_modules', 'project_modules.id', '=', 'project_updates.modules_id')
                ->where('project_updates.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_updates.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_updates.release_note',
            'project_updates.url',
            'project_updates.upload',
            'project_versions.version_name',
            'deployment_targets.name',
            'project_modules.name',
        ], $request);
        $data['list'] = $query->orderBy('project_updates.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['deployment_target_list'] = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['check_list'] = Check_list::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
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

        return view('project.update',$data);
    }

    public function update_save(Request $request){
        $input = $request->all();

        $project_version = Project_update::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            if ($image = $request->file('upload')){
                $saveData['upload'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/updates');
                $image->move($destinationPath, $saveData['upload']);

                if($project_version->upload){
                    if (file_exists(public_path('uploads/updates/'.$project_version->upload))) {
                        unlink(public_path('uploads/updates/'.$project_version->upload));
                    }
                }
            }
            $saveData['release_note'] = $request->release_note;
            $saveData['url'] = $request->url;
            $project_version->update($saveData);

            toastr()->success('Project updates updated successfully.');
        }else{
            toastr()->success('Project updates added successfully.');
        }
        return back()->withInput();
    }
    
}
