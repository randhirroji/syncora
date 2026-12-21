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
use App\Models\Project_nda;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectNdaController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_nda::where('project_id',$request->project_id)->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['nda_name', 'description'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['project_id'] = $request->project_id;

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

          $data['role_id'] = "";

          if($project_role){
            $data['role_id'] = $project_role->role_id;
          }
        return view('project.nda',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_nda::where('id',$request->nda_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['nda_name'] = $request->nda_name;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $project_version->update($saveData);

            toastr()->success('Project nda updated successfully.');
        }else{

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['nda_name'] = $request->nda_name;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['status'] = 1;
            Project_nda::create($saveData);

            toastr()->success('Project nda added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_nda::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project nda status change successfully.');
        return back()->withInput();
    }
    
}
