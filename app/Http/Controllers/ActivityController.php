<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Activity;
use App\Models\Activity_user;
use App\Models\Project;
use App\Models\Rnd;
use App\Models\Estimation;
use App\Models\Hosting;
use App\Models\Lead;
use App\Models\User;

class ActivityController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Activity::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['completed_count'] = (clone $query)->where('is_completed', 1)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['type', 'title'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key=>$value){
            if($value->type == "MARKETING"){
                $lead = Lead::select(['client_name','id'])->where('id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->client_name;
                }
            }else if($value->type == "PROJECT"){
                $lead = Project::select(['project_name','id'])->where('id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->project_name;
                }
            }else if($value->type == "PRODUCT"){
                $lead = Project::select(['projects.id','projects.product_id','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->product_name;
                }
            }else if($value->type == "ESTIMATION"){
                $lead = Estimation::select(['name','id'])->where('id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->name;
                }
            }else if($value->type == "HOSTING"){
                $lead = Hosting::select(['name','id'])->where('id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->name;
                }
            }else if($value->type == "RND"){
                $lead = Rnd::select(['title','id'])->where('id',$value->type_id)->first();
                if($lead){
                    $value->type_name = $lead->title;
                }
            }else{
                $value->type_name = "";
            }
            $value->users = Activity_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'activity_users.user_id', '=', 'users.id')->where('activity_id',$value->id)->get();
        }
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;

        return view('activity.list',$data);
    }

    public function add(){
        $data = [];
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Project')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['product_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Product')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['rnd_list'] = Rnd::select(['title as name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['estimation_list'] = Estimation::select(['name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['hosting_list'] = Hosting::select(['name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['lead_list'] = Lead::select(['client_name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('activity.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Activity::where('title',$request->title)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];

            if($request->type_id1){
                $saveData['type_id'] = $request->type_id1;
            }else if($request->type_id2){
                $saveData['type_id'] = $request->type_id2;
            }else if($request->type_id3){
                $saveData['type_id'] = $request->type_id3;
            }else if($request->type_id4){
                $saveData['type_id'] = $request->type_id4;
            }else if($request->type_id5){
                $saveData['type_id'] = $request->type_id5;
            }else if($request->type_id6){
                $saveData['type_id'] = $request->type_id6;
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['type'] = $request->type;
            
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['date'] = $request->date;
            $saveData['time'] = $request->time;
            $saveData['status'] = $request->status;

            Activity::create($saveData);
        
            toastr()->success('Activity added successfully.');
            return redirect()->route('activity');
        }else{
            toastr()->warning('Activity already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Activity::where('id',$request->id)->first();
        if($data['details']){
            if($data['details']->type == 'PROJECT'){
                $p = Project::where('id', $data['details']->type_id)->first();
                $data['details']->type_name1 = ($p) ? $p->project_name : '';
            }else if($data['details']->type == 'PRODUCT'){
                $p = Project::leftJoin('products', 'products.id', '=', 'projects.product_id')->where('projects.id', $data['details']->type_id)->first();
                $data['details']->type_name2 = ($p) ? $p->product_name : '';
            }else if($data['details']->type == 'RND'){
                $r = Rnd::where('id', $data['details']->type_id)->first();
                $data['details']->type_name3 = ($r) ? $r->title : '';
            }else if($data['details']->type == 'ESTIMATION'){
                $e = Estimation::where('id', $data['details']->type_id)->first();
                $data['details']->type_name4 = ($e) ? $e->name : '';
            }else if($data['details']->type == 'HOSTING'){
                $h = Hosting::where('id', $data['details']->type_id)->first();
                $data['details']->type_name5 = ($h) ? $h->name : '';
            }else if($data['details']->type == 'MARKETING'){
                $l = Lead::where('id', $data['details']->type_id)->first();
                $data['details']->type_name6 = ($l) ? $l->client_name : '';
            }
        }
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Project')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['product_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Product')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['rnd_list'] = Rnd::select(['title as name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['estimation_list'] = Estimation::select(['name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['hosting_list'] = Hosting::select(['name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['lead_list'] = Lead::select(['client_name','id'])->where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('activity.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Activity::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];

            if($request->type_id1){
                $saveData['type_id'] = $request->type_id1;
            }else if($request->type_id2){
                $saveData['type_id'] = $request->type_id2;
            }else if($request->type_id3){
                $saveData['type_id'] = $request->type_id3;
            }else if($request->type_id4){
                $saveData['type_id'] = $request->type_id4;
            }else if($request->type_id5){
                $saveData['type_id'] = $request->type_id5;
            }else if($request->type_id6){
                $saveData['type_id'] = $request->type_id6;
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['type'] = $request->type;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['date'] = $request->date;
            $saveData['time'] = $request->time;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);
            toastr()->success('Activity updated successfully.');
            return redirect()->route('activity');
        }else{
            toastr()->warning('Activity already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Activity::where('id',$id)->delete();
        toastr()->success('Activity deleted successfully.');
        return redirect()->route('activity');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Activity::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Activity status change successfully.');
        return redirect()->route('activity');
    }

    public function view(Request $request){
        $data =[];
        $data['details'] = Activity::where('id',$request->id)->first();

        if($data['details']->type == "MARKETING"){
            $lead = Lead::select(['client_name','id'])->where('id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->client_name;
            }
        }else if($data['details']->type == "PROJECT"){
            $lead = Project::select(['project_name','id'])->where('id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->project_name;
            }
        }else if($data['details']->type == "PRODUCT"){
            $lead = Project::select(['projects.id','projects.product_id','products.name as product_name'])
                        ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                        ->where('projects.id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->product_name;
            }
        }else if($data['details']->type == "ESTIMATION"){
            $lead = Estimation::select(['name','id'])->where('id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->name;
            }
        }else if($data['details']->type == "HOSTING"){
            $lead = Hosting::select(['name','id'])->where('id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->name;
            }
        }else if($data['details']->type == "RND"){
            $lead = Rnd::select(['title','id'])->where('id',$data['details']->type_id)->first();
            if($lead){
                $data['details']->type_name = $lead->title;
            }
        }else{
            $data['list'][$key]->type_name = "";
        }

        $data['user_list'] = Activity_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image','activity_users.is_completed','activity_users.created_at'])->leftJoin('users', 'activity_users.user_id', '=', 'users.id')->where('activity_id',$request->id)->get();
        return view('activity.view',$data);
    }

    public function completed(Request $request){
        $id = $request->id;

        $loginCheck = Activity::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Activity status change successfully.');
        return redirect()->route('activity');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $activity_id = isset($input['activity_id'])?$input['activity_id']:'';

        Activity_user::where('activity_id',$activity_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'activity_id'){

            }else{
                $insertData = [
                    "activity_id"=>$activity_id,
                    "user_id"=>$val
                ];
                Activity_user::create($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
}
