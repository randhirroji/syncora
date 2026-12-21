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
use App\Models\Project_maintenance;
use App\Models\Project_version;
use App\Models\Project_maintenance_hour;
use App\Models\Project_role;

class ProjectMaintenanceController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);

        $query = Project_maintenance::select(['project_maintenances.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_maintenances.version_id')
                        ->where('project_maintenances.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_maintenances.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_maintenances.name',
            'project_maintenances.description',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_maintenances.created_at','DESC')->paginate($perPage)->withQueryString();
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
        
        return view('project.maintenance',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_maintenance::where('id',$request->id)->first();
        // dd($project_version);
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['hours'] = $request->hours;
            $saveData['minute'] = $request->minute;
            $saveData['date'] = $request->date;
            $project_version->update($saveData);

            toastr()->success('Project maintenance updated successfully.');
        }else{

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['version_id'] = $request->version_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['hours'] = $request->hours;
            $saveData['minute'] = $request->minute;
            $saveData['date'] = $request->date;
            $saveData['status'] = 1;
            Project_maintenance::create($saveData);

            toastr()->success('Project maintenance added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_maintenance::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project maintenance status change successfully.');
        return back()->withInput();
    }

    public function add_hours(Request $request){
        $saveData = [];
        $saveData['project_id'] = $request->project_id;
        $saveData['project_maintenance_id'] = $request->project_maintenance_id;
        $saveData['hours'] = $request->hours;
        // dd($saveData);
        Project_maintenance_hour::create($saveData);

        $project_version = Project_maintenance::where('id',$request->project_maintenance_id)->first();
        if($project_version){
            $hours = Project_maintenance_hour::where('project_maintenance_id',$request->project_maintenance_id)->sum('hours');
            $saveData = [];
            $saveData['hours'] = $hours;
            $project_version->update($saveData);
        }
    
        toastr()->success('Project issues added successfully.');
        return back()->withInput();
    }

    public function hours_list(Request $request){
        $project_maintenance_id = $request->project_maintenance_id;
        $data = [];
        $data['result'] = Project_maintenance_hour::where('project_maintenance_id',$project_maintenance_id)->get();
        echo json_encode($data);
    }

    
    public function delete(Request $request){
        $id = $request->id;
        Project_maintenance::where('id',$id)->delete();
        toastr()->success('Project maintenance deleted successfully.');
        return back()->withInput();
    }
    
}
