<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use DB;

use App\Models\Project;
use App\Models\User;
use App\Models\Project_user;
use App\Models\Project_version;
use App\Models\Deployment_target;
use App\Models\Project_deployment_target_user;
use App\Models\Project_launch_countries;
use App\Models\Country;
use App\Models\Client;
use App\Models\Project_role;
use App\Models\Product;

class ProjectController extends Controller
{

    public function dashboard(Request $request){
        
        $data = [];
        // $qrcode_name = md5("1".time()).".svg";
        //     $product_url = url('/project/detail/1');
        //     $image = QrCode::format('svg')
        //             ->size(300)
        //             ->generate($product_url);

        // Storage::put('qrcode.svg', $image);

        return view('project.dashboard',$data);
    }

    public function list(Request $request){
        $data = [];
        $data['search_project_type'] = $request->search_project_type;
        if(session()->get('pmz_user_type') == 'super_admin'){
            $query = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC');
            $data['total_count'] = Project::where('is_completed',0)->count();
            $data['active_count'] = Project::where('is_completed',0)->where('status',1)->count();
            $data['recently_added'] = Project::where('is_completed',0)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        }else if(session()->get('pmz_user_type') == 'company'){
            $query = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC');
            $data['total_count'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->count();
            $data['active_count'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->where('status',1)->count();
            $data['recently_added'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();

            // dd($data);
        }else{
            $query = Project_user::select(['projects.*','products.name as product_name'])
                            ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('project_users.user_id',session()->get('pmz_user_id'))
                            ->where('is_completed',0)
                            ->where('project_users.status',1)
                            ->orderBy('id','DESC');
            $data['total_count'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                        ->where('project_users.user_id',session()->get('pmz_user_id'))
                                        ->where('is_completed',0)->count();
            $data['active_count'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                        ->where('project_users.user_id',session()->get('pmz_user_id'))
                                        ->where('is_completed',0)->where('projects.status',1)->count();
            $data['recently_added'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                        ->where('project_users.user_id',session()->get('pmz_user_id'))
                                        ->whereMonth('project_users.created_at', date('m'))->whereYear('project_users.created_at', date('Y'))->where('is_completed',0)->count();
        }
        $searchProjectType = (string) $request->input('search_project_type', '');
        if ($searchProjectType !== '') {
            $query->where('projects.project_type', $searchProjectType);
        }
        $data['search_project_type'] = $searchProjectType;
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'projects.status', $request);
        $search = $this->applyTableSearch($query, ['projects.project_name', 'products.name', 'projects.project_type'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];

        foreach($data['list'] as $key=>$value){
            $data['list'][$key]->users = Project_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$value->id)->get();
        }
        return view('project.list',$data);
    }

    public function project_completed(Request $request){
        $data = [];
        $data['search_project_type'] = $request->search_project_type;
        if(session()->get('pmz_user_type') == 'super_admin'){
            $query = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC');
            $data['total_count'] = Project::where('is_completed',0)->count();
            $data['active_count'] = Project::where('is_completed',0)->where('status',1)->count();
            $data['recently_added'] = Project::where('is_completed',0)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        }else if(session()->get('pmz_user_type') == 'company'){
            $query = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('is_completed',1)
                            ->orderBy('projects.id','DESC');
            $data['total_count'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',1)->count();
            $data['active_count'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',1)->where('status',1)->count();
            $data['recently_added'] = Project::where('company_id',session()->get('pmz_user_company_id'))->where('is_completed',1)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        }else{
            $query = Project_user::select(['projects.*','products.name as product_name'])
                            ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('project_users.user_id',session()->get('pmz_user_id'))
                            ->where('is_completed',1)
                            ->orderBy('id','DESC');
            $data['total_count'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))->where('project_users.user_id',session()->get('pmz_user_id'))->where('is_completed',0)->count();
            $data['active_count'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))->where('project_users.user_id',session()->get('pmz_user_id'))->where('is_completed',0)->where('projects.status',1)->count();
            $data['recently_added'] = Project_user::select(['project_users.id'])
                                        ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                        ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                        ->where('project_users.user_id',session()->get('pmz_user_id'))
                                        ->whereMonth('project_users.created_at', date('m'))->whereYear('project_users.created_at', date('Y'))->where('is_completed',0)->count();
        }
        $data['stat_total_completed'] = (clone $query)->count();
        $data['stat_this_month_completed'] = (clone $query)->where('projects.created_at', '>=', now()->startOfMonth())->count();
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'projects.status', $request);
        $search = $this->applyTableSearch($query, ['projects.project_name', 'products.name', 'projects.project_type'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];

        foreach($data['list'] as $key=>$value){
            $data['list'][$key]->users = Project_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$value->id)->get();
        }
        return view('project.completed_list',$data);
    }

    public function add(){
        $data = [];
        $data['client_list'] = Client::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['deployment_target'] = Deployment_target::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['timezone_list'] = \DateTimeZone::listIdentifiers();
        // dd($data);
        $data['country_list'] = Country::where('status',1)->get();
        $data['product_list'] = Product::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('project.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'project_type' => 'required'
                        ]);
        // $loginCheck = Project::where('project_name',$request->project_name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (1){

            $saveData = [];
            if ($image = $request->file('project_icon')){
                $saveData['project_icon'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/project/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['project_icon']);


                $destinationPath = public_path('/uploads/project');
                $image->move($destinationPath, $saveData['project_icon']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_name'] = $request->project_name;
            $saveData['product_id'] = $request->product_id;
            $saveData['project_timezone'] = $request->project_timezone;
            $saveData['project_target_audience'] = $request->project_target_audience;
            $saveData['project_client_name'] = $request->project_client_name;
            $saveData['start_date'] = $request->start_date;
            $saveData['project_type'] = $request->project_type;
            $saveData['total_hours'] = $request->total_hours;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;


            // dd($saveData);
            $project = Project::create($saveData);

            $users = $request->users;

            if($users && count($users)){
                $insertData = [];
                $insertData['project_id'] = $project->id;
                foreach ($users as $key => $value) {
                    $insertData['deployment_target_id'] = $value;
                    Project_deployment_target_user::create($insertData);
                }
            }

            $project_launch_countries = $request->project_launch_countries;

            if($project_launch_countries && count($project_launch_countries)){
                $insertData = [];
                $insertData['project_id'] = $project->id;
                foreach ($project_launch_countries as $key => $value) {
                    $insertData['country_id'] = $value;
                    Project_launch_countries::create($insertData);
                }

            }

            $qrcode_name = md5($project->id . time()) . '.svg';
            $product_url = url('/project/detail/' . $project->id);
            $destinationPath = public_path('uploads/project_qrcode');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            QrCode::format('svg')
                ->size(300)
                ->generate($product_url, $destinationPath . DIRECTORY_SEPARATOR . $qrcode_name);

            $project->update(['qrcode_name' => $qrcode_name]);

            toastr()->success('Project added successfully.');
            return redirect()->route('project');
        }else{
            toastr()->warning('Project already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Project::where('id',$request->project_id)->first();
        if(!$data['details']){
            abort(404, 'Project not found.');
        }

        if(session()->get('pmz_user_type') == 'company' && session()->get('pmz_user_company_id')){
            if($data['details']->company_id != session()->get('pmz_user_company_id')){
                abort(403, 'Unauthorized access to project.');
            }
        }
        if($data['details']){
            $prod = Product::where('id', $data['details']->product_id)->first();
            $data['details']->product_name = ($prod) ? $prod->name : '';

            $c = Client::where('id', $data['details']->project_client_name)->first();
            if($c){
                $c_title = (strtolower($c->title) != "other" && $c->title) ? $c->title . ' ' : '';
                $data['details']->client_name = trim($c_title . $c->first_name . ' ' . $c->middle_name . ' ' . $c->last_name);
            }else{
                $data['details']->client_name = '';
            }

            $lc_ids = Project_launch_countries::where('project_id', $data['details']->id)->pluck('country_id')->toArray();
            if(!empty($lc_ids)){
                $lc_names = Country::whereIn('id', $lc_ids)->pluck('name')->toArray();
                $data['details']->launch_country_names = implode(', ', $lc_names);
            }else{
                $data['details']->launch_country_names = '';
            }

            $dt_ids = Project_deployment_target_user::where('project_id', $data['details']->id)->pluck('deployment_target_id')->toArray();
            if(!empty($dt_ids)){
                $dt_names = Deployment_target::whereIn('id', $dt_ids)->pluck('name')->toArray();
                $data['details']->deployment_target_names = implode(', ', $dt_names);
            }else{
                $data['details']->deployment_target_names = '';
            }
        }
        $data['client_list'] = Client::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['deployment_target'] = Deployment_target::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['timezone_list'] = \DateTimeZone::listIdentifiers();
        $deployment_target_user = Project_deployment_target_user::where('project_id',$request->project_id)->get();

        $data['deployment_target_user'] = [];

        foreach ($deployment_target_user as $key => $value) {
            array_push($data['deployment_target_user'], $value->deployment_target_id);
        }

        $project_launch_countries = Project_launch_countries::where('project_id',$request->project_id)->get();

        $data['project_launch_countries'] = [];

        foreach ($project_launch_countries as $key => $value) {
            array_push($data['project_launch_countries'], $value->country_id);
        }
        $data['project_id'] = $request->project_id;

        $data['country_list'] = Country::where('status',1)->get();
        $data['product_list'] = Product::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();

        $project_role = Project_role::where('user_id',session()->get('pmz_user_id'))->where('project_id',$data['project_id'])->first();

        $data['role_id'] = "";

        if($project_role){
            $data['role_id'] = $project_role->role_id;
        }
        // dd($data);
        return view('project.edit',$data);
    }

    public function update(Request $request){
        $input = $request->all();
        $validatedData = $request->validate([
                            'project_type' => 'required'
                        ]);

        $loginCheck = Project::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('project_icon')){
                $saveData['project_icon'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/project/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['project_icon']);


                $destinationPath = public_path('/uploads/project');
                $image->move($destinationPath, $saveData['project_icon']);

                if($loginCheck->project_icon){
                    if (file_exists(public_path('uploads/project/'.$loginCheck->project_icon))) {
                        unlink(public_path('uploads/project/'.$loginCheck->project_icon));
                    }
                    if (file_exists(public_path('uploads/project/thumbnail/'.$loginCheck->project_icon))) {
                        unlink(public_path('uploads/project/thumbnail/'.$loginCheck->project_icon));
                    }
                }
            }
            $saveData['project_name'] = $request->project_name;
            $saveData['product_id'] = $request->product_id;
            $saveData['project_timezone'] = $request->project_timezone;
            $saveData['project_target_audience'] = $request->project_target_audience;
            $saveData['project_client_name'] = $request->project_client_name;
            $saveData['project_launch_countries'] = $request->project_launch_countries;
            $saveData['start_date'] = $request->start_date;
            $saveData['project_type'] = $request->project_type;
            $saveData['total_hours'] = $request->total_hours;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);
            $users = $request->users;
            Project_deployment_target_user::where('project_id',$request->id)->delete();
            if($users && count($users)){
                $insertData = [];
                $insertData['project_id'] = $request->id;
                foreach ($users as $key => $value) {
                    $insertData['deployment_target_id'] = $value;
                    Project_deployment_target_user::create($insertData);
                }
            }

            $project_launch_countries = $request->project_launch_countries;

            Project_launch_countries::where('project_id',$request->id)->delete();
            if($project_launch_countries && count($project_launch_countries)){
                $insertData = [];
                $insertData['project_id'] = $request->id;
                foreach ($project_launch_countries as $key => $value) {
                    $insertData['country_id'] = $value;
                    Project_launch_countries::create($insertData);
                }

            }

            toastr()->success('Project updated successfully.');
            return redirect()->route('project');
        }else{
            toastr()->warning('Project already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Project::where('id',$id)->delete();
        toastr()->success('Project deleted successfully.');
        return redirect()->route('project');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Project::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Project status change successfully.');
        return redirect()->route('project');
    }

    public function is_completed(Request $request){
        $id = $request->id;

        $loginCheck = Project::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed_init){
                $loginCheck->update(["is_completed_init"=>0]);
            }else{
                $loginCheck->update(["is_completed_init"=>1]);
            }
        }

        toastr()->success('Project completed successfully.');
        return redirect()->route('project');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $project_id = isset($input['project_id'])?$input['project_id']:'';

        Project_user::where('project_id',$project_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'project_id'){

            }else{
                $insertData = [
                    "project_id"=>$project_id,
                    "user_id"=>$val
                ];
                Project_user::create($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }

    public function version(){

    }
    
}
