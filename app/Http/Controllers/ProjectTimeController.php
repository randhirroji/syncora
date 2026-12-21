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
use App\Models\Project_time;
use App\Models\Project_time_hour;
use App\Models\Delivery_department;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectTimeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_time::select(['project_times.*','project_versions.version_name','project_modules.name as modules_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_times.version_id')
                        ->leftJoin('project_modules', 'project_modules.id', '=', 'project_times.modules_id')
                        ->where('project_times.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_times.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_versions.version_name',
            'project_modules.name',
        ], $request);
        $data['list'] = $query->orderBy('project_times.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        
        $data['project_id'] = $request->project_id;
        $data['version_id'] = $request->version_id;
        $data['delivery_department_list'] = Delivery_department::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->orderBy('name','ASC')->get();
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

        foreach($data['list'] as $key => $value){
            $value->hours = Project_time_hour::where('project_time_id',$value->id)->get();
            $value->time = Project_time_hour::where('project_time_id',$value->id)->sum('time');
        }
        
        return view('project.time',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Project_time::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;

            $project_version->update($saveData);

            Project_time_hour::where('project_time_id',$request->id)->delete();
            $delivery_department_id = $request->delivery_department_id;
            $time = $request->time;

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['project_time_id'] = $request->id;

            foreach($delivery_department_id as $key => $value){
                $saveData['delivery_department_id'] = $value;
                $saveData['time'] = $time[$key];
                // dd($saveData);
                Project_time_hour::create($saveData);
            }

            toastr()->success('Project time updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['project_id'] = $request->project_id;
            // $saveData['time'] = $request->time;
            $saveData['status'] = 1;

            $project_time = Project_time::create($saveData);

            $delivery_department_id = $request->delivery_department_id;
            $time = $request->time;

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['project_time_id'] = $project_time->id;

            foreach($delivery_department_id as $key => $value){
                $saveData['delivery_department_id'] = $value;
                $saveData['time'] = $time[$key];
                // dd($saveData);
                Project_time_hour::create($saveData);
            }

            toastr()->success('Project time added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_time::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project time status change successfully.');
        return back()->withInput();
    }
    
}
