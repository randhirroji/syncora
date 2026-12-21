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
use App\Models\Project_faq;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectFaqController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_faq::select(['project_faqs.*','project_versions.version_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_faqs.version_id')
                        ->where('project_faqs.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_faqs.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_faqs.question',
            'project_faqs.answer',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_faqs.created_at','DESC')->paginate($perPage)->withQueryString();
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
        
        return view('project.faq',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_faq::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['question'] = $request->question;
            $saveData['version_id'] = $request->version_id;
            $project_version->update($saveData);

            toastr()->success('Project faq updated successfully.');
        }else{

            $saveData = [];
            $saveData['q_user_id'] = session()->get('pmz_user_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['version_id'] = $request->version_id;
            $saveData['question'] = $request->question;
            $saveData['status'] = 1;
            Project_faq::create($saveData);

            toastr()->success('Project faq added successfully.');
        }
        return back()->withInput();
    }

    public function save_answer(Request $request){
        $input = $request->all();

        $project_version = Project_faq::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['a_user_id'] = session()->get('pmz_user_id');
            $saveData['answer'] = $request->answer;
            $project_version->update($saveData);

            toastr()->success('Project faq answer updated successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_faq::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project faq status change successfully.');
        return back()->withInput();
    }
    
}
