<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_reach_us;
use App\Models\User;
use App\Models\Project;
use App\Models\Project_user;
use App\Models\Project_launch_countries;
use App\Models\Project_deployment_target_user;
use App\Models\User_time_sheet;
use App\Models\Project_time;
use App\Models\Project_time_hour;
use App\Models\Client;

class HomeController extends Controller
{
    public function index(){

        if(session()->has('pmz_user_type')){
            // if(session()->get('pmz_user_type') == "super_admin"){
            //     return redirect()->route('dashboard.super');
            // }else if(session()->get('pmz_user_type') == "company"){
            //     return redirect()->route('dashboard.company');
            // }else if(session()->get('pmz_user_type') == "user"){
            //     return redirect()->route('dashboard.user');
            // }
        }
        return view('home');
    }

    public function client_details($id){

        if(session()->has('pmz_client_id')){
            if(session()->get('pmz_client_id') == $id){

            }else{
                session()->put('pmz_client_id',$id);
                session()->put('pmz_client_status',null);
            }
        }
        
        // dd(session()->has('pmz_client_status'));
        if(!session()->has('pmz_client_status')){
            return redirect()->route('client_project_password',$id);
        }
        
        $data = [];
        $data['list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.project_client_name',$id)
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC')->get();

        foreach($data['list'] as $key=>$value){
            $data['list'][$key]->users = Project_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'project_users.user_id', '=', 'users.id')->where('project_id',$value->id)->count();
        }

        return view('client',$data);
    }

    public function client_project_password($id){
        $data = [];
        $data['id'] = $id;

        return view('client_password',$data);
    }

    public function client_project_password_save(Request $request){
        $id = $request->id;
        $otp = $request->otp;

        $client = Client::where('id',$id)->where('qrcode_password',$otp)->first();

        if($client){
            session()->put('pmz_client_id',$id);
            session()->put('pmz_client_status',$id);
            return redirect()->route('client_details',$id);
        }else{
            toastr()->warning('Invalid otp');
            return back()->withInput();
        }
    }

    public function client_project_details(Request $request){
        if(!session()->has('pmz_client_status')){
            return redirect()->route('client_project_password',$request->id);
        }else{
            if(session()->get('pmz_client_status') != $request->id){
                return redirect()->route('client_project_password',$request->id);
            }
        }

        $project_id = $request->id;
        $type = $request->type;
        
        $data = [];
        $data['project_id'] = $project_id;
        $data['type'] = $type;
        $data['project_detail'] = Project::select(['projects.*','products.name as product_name','clients.title as client_title','clients.first_name as client_first_name','clients.middle_name as client_middle_name','clients.last_name as client_last_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->leftJoin('clients', 'clients.id', '=', 'projects.project_client_name')
                            ->where('projects.id',$project_id)->first();

        $data['launch_country'] = Project_launch_countries::select(['countries.id','countries.name'])
                                        ->leftJoin('countries', 'countries.id', '=', 'project_launch_countries.country_id')
                                        ->where('project_launch_countries.project_id',$project_id)->get();
        $data['deployment_target'] = Project_deployment_target_user::select(['deployment_targets.id','deployment_targets.name'])
                                        ->leftJoin('deployment_targets', 'deployment_targets.id', '=', 'project_deployment_target_users.deployment_target_id')
                                        ->where('project_deployment_target_users.project_id',$project_id)->get();

        $data['time_acquired'] = Project_time::select(['project_times.*','project_versions.version_name','project_modules.name as modules_name'])
                        ->leftJoin('project_versions', 'project_versions.id', '=', 'project_times.version_id')
                        ->leftJoin('project_modules', 'project_modules.id', '=', 'project_times.modules_id')
                        ->where('project_times.project_id',$project_id)
                        ->orderBy('project_times.created_at','DESC')->get();
        foreach($data['time_acquired'] as $key => $value){
            $data['time_acquired'][$key]->hours = Project_time_hour::where('project_time_id',$value->id)->get();
            $data['time_acquired'][$key]->time = Project_time_hour::where('project_time_id',$value->id)->sum('time');
        }

        $data['time_taken'] = User_time_sheet::select(['user_time_sheets.*','projects.project_name','projects.project_icon','users.title as user_title','users.first_name','users.middle_name','users.last_name','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'user_time_sheets.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->leftJoin('users', 'users.id', '=', 'user_time_sheets.user_id')
                                ->where('user_time_sheets.project_id',$project_id)
                                ->where('user_time_sheets.is_approved',1)
                                ->orderBy('user_time_sheets.created_at','DESC')->get();

        $data['maintenance_status'] = [];

        return view('project',$data);
    }

    public function reach_us(Request $request){
        $saveData = [];
        $saveData['email'] = $request->email;
        $saveData['phone'] = $request->phone;
        $saveData['message'] = $request->message;

        User_reach_us::create($saveData);
        toastr()->success('Thanks for reaching out to us!');
        return redirect()->route('index');
    }
    
}
