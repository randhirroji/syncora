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
use App\Models\Project_test_case;
use App\Models\Project_role;

class ProjectTestCaseController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Project_test_case::select(['project_test_cases.*','project_versions.version_name','project_modules.name as modules_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_test_cases.version_id')
                        ->leftJoin('project_modules', 'project_modules.id', '=', 'project_test_cases.modules_id')
                        ->where('project_test_cases.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_test_cases.version_id',$request->version_id);
        }
        $query->orderBy('project_test_cases.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['project_test_cases.title', 'project_test_cases.description', 'project_versions.version_name', 'project_modules.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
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
        
        return view('project.test_case',$data);
    }

    public function save(Request $request){
        $validatedData = Validator::make($request->all(), [
            'title' => 'required',
            'project_id' => 'required'
        ]);

        if ($validatedData->fails()) {
            toastr()->error('Title and Project are required.');
            return back()->withErrors($validatedData)->withInput();
        }

        $input = $request->all();
        // dd($input);
        $project_version = Project_test_case::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $project_version->update($saveData);

            toastr()->success('Project test case updated successfully.');
        }else{

            $saveData = [];

            $saveData['version_id'] = $request->version_id;
            $saveData['modules_id'] = $request->modules_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;

            // dd($saveData);
            Project_test_case::create($saveData);

            toastr()->success('Project test case added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_test_case::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project test case status change successfully.');
        return back()->withInput();
    }

    public function delete(Request $request){
        $id = $request->id;
        $testCase = Project_test_case::where('id', $id)->first();
        if ($testCase) {
            $testCase->delete();
            toastr()->success('Project test case deleted successfully.');
        } else {
            toastr()->error('Test case not found.');
        }
        return back()->withInput();
    }
    
}
