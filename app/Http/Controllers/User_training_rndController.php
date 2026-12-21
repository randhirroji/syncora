<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Training;
use App\Models\Training_user;
use App\Models\Training_log;
use App\Models\Technology;
use App\Models\User;
use App\Models\Rnd;
use App\Models\Rnd_keyword;
use App\Models\Rnd_log;
use App\Models\Rnd_user;
use App\Models\Activity_user;
use App\Models\Project;
use App\Models\Estimation;
use App\Models\Hosting;
use App\Models\Lead;

class User_training_rndController extends Controller
{

    public function user_training(Request $request){
        $data = [];
        $query = Training_user::select(['trainings.*','technologies.name as technology_name'])
                            ->leftJoin('trainings','trainings.id', '=', 'training_users.training_id')
                            ->leftJoin('technologies','technologies.id', '=', 'trainings.technology_id')
                            ->where('training_users.user_id',session()->get('pmz_user_id'))->orderBy('trainings.created_at','DESC');

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'trainings.status', $request);
        $search = $this->applyTableSearch($query, ['trainings.title', 'technologies.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('training_rnd.training',$data);
    }

    public function user_training_view(Request $request){
        $data = [];
        $data['training_id'] = $request->id;
        $data['details'] = Training::select(['trainings.*','technologies.name as technology_name'])
                            ->leftJoin('technologies','technologies.id', '=', 'trainings.technology_id')
                            ->where('trainings.id',$request->id)->first();

        $data['training_log'] = Training_log::where('training_id',$request->id)->where('user_id',session()->get('pmz_user_id'))->get();

        $data['training_user_detail'] = Training_user::where('training_id',$request->id)->where('user_id',session()->get('pmz_user_id'))->first();

        return view('training_rnd.training_view',$data);
    }

    public function user_training_log_save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Training_log::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['training_id'] = $request->training_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('Training log updated successfully.');
        }else{

            $saveData = [];
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['training_id'] = $request->training_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            Training_log::create($saveData);

            toastr()->success('Training log added successfully.');
        }
        return back()->withInput();
    }

    public function user_training_completed(Request $request){
        $id = $request->id;

        $loginCheck = Training_user::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Training status change successfully.');
        return back()->withInput();
    }

    public function user_rnd(Request $request){
        $data = [];
        $query = Rnd_user::select(['rnds.*'])
                            ->leftJoin('rnds','rnds.id', '=', 'rnd_users.rnd_id')
                            ->where('rnd_users.user_id',session()->get('pmz_user_id'))
                            ->where('rnds.company_id',session()->get('pmz_user_company_id'))
                            ->orderBy('rnds.created_at','DESC');

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'rnds.status', $request);
        $search = $this->applyTableSearch($query, ['rnds.project_type', 'rnds.title'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;

        return view('training_rnd.rnd',$data);
    }

    public function user_rnd_completed(Request $request){
        $id = $request->id;

        $loginCheck = Rnd_user::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Rnd status change successfully.');
        return back()->withInput();
    }

    public function user_rnd_view(Request $request){
        $data = [];
        $data['rnd_id'] = $request->id;
        $data['details'] = Rnd::select(['rnds.*'])
                            ->where('id',$request->id)->first();

        $keyword = explode(',',$data['details']->keyword);

        $data['rnd_keyword'] = Rnd_keyword::whereIn('id',$keyword)->get();

        $data['rnd_log'] = Rnd_log::where('rnd_id',$request->id)->get();
        $data['rnd_user_detail'] = Rnd_user::where('rnd_id',$request->id)->where('user_id',session()->get('pmz_user_id'))->first();

        return view('training_rnd.rnd_view',$data);
    }

    public function user_rnd_log_save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Rnd_log::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('RND log updated successfully.');
        }else{

            $saveData = [];

            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $saveData['status'] = 1;
            Rnd_log::create($saveData);

            toastr()->success('RND log added successfully.');
        }
        return back()->withInput();
    }

    public function user_activity(Request $request){
        $data = [];
        $query = Activity_user::select(['activities.*','activity_users.id as activity_user_id','activity_users.is_completed'])
                            ->leftJoin('activities','activities.id', '=', 'activity_users.activity_id')
                            ->where('activity_users.user_id',session()->get('pmz_user_id'))->orderBy('activity_users.created_at','DESC');

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'activity_users.is_completed', $request);
        $search = $this->applyTableSearch($query, ['activities.type', 'activities.title'], $request);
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
        }

        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('training_rnd.activity',$data);
    }

    public function user_activity_completed(Request $request){
        $id = $request->id;

        $loginCheck = Activity_user::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Rnd status change successfully.');
        return back()->withInput();
    }
}
