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
use App\Models\Project_asset;
use App\Models\Project_version;
use App\Models\Project_role;

class ProjectAssetController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Project_asset::select(['project_assets.*','project_versions.version_name'])
                ->leftJoin('project_versions', 'project_versions.id', '=', 'project_assets.version_id')
                ->where('project_assets.project_id',$request->project_id);
        if($request->version_id){
            $query->where('project_assets.version_id',$request->version_id);
        }
        $search = $this->applyTableSearch($query, [
            'project_assets.title',
            'project_assets.info',
            'project_assets.link',
            'project_versions.version_name',
        ], $request);
        $data['list'] = $query->orderBy('project_assets.created_at','DESC')->paginate($perPage)->withQueryString();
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
        
        return view('project.assets',$data);
    }

    public function save(Request $request){
        $input = $request->all();

        $project_version = Project_asset::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['title'] = $request->title;
            $saveData['info'] = $request->info;
            $saveData['link'] = $request->link;
            $project_version->update($saveData);

            toastr()->success('Project assets updated successfully.');
        }else{

            $saveData = [];
            $saveData['version_id'] = $request->version_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['title'] = $request->title;
            $saveData['info'] = $request->info;
            $saveData['link'] = $request->link;
            $saveData['created_by'] = session()->get('pmz_user_id');
            $saveData['status'] = 1;
            Project_asset::create($saveData);

            toastr()->success('Project assets added successfully.');
        }
        return back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project_asset::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project assets status change successfully.');
        return back()->withInput();
    }
    
}
