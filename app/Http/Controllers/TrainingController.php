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

class TrainingController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Training::select(['trainings.*','technologies.name as technology_name'])
                            ->leftJoin('technologies','technologies.id', '=', 'trainings.technology_id')
                            ->where('trainings.company_id',session()->get('pmz_user_company_id'))->orderBy('trainings.created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('trainings.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('trainings.status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('trainings.created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'trainings.status', $request);
        $search = $this->applyTableSearch($query, ['trainings.title', 'technologies.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key=>$value){
            $value->users = Training_user::select(['users.id','users.first_name','users.last_name','users.profile_image','training_users.is_completed'])->leftJoin('users', 'training_users.user_id', '=', 'users.id')->where('training_id',$value->id)->get();
        }
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('training.list',$data);
    }

    public function add(){
        $data = [];
        $data['technology_list'] = Technology::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('training.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'technology_id' => 'required'
                        ]);
        $loginCheck = Training::where('title',$request->title)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['technology_id'] = $request->technology_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['text'] = $request->text;
            $saveData['status'] = $request->status;

            Training::create($saveData);
        
            toastr()->success('Training added successfully.');
            return redirect()->route('training');
        }else{
            toastr()->warning('Training already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Training::where('id',$request->id)->first();
        if($data['details']){
            $tech = Technology::where('id', $data['details']->technology_id)->first();
            $data['details']->technology_name = ($tech) ? $tech->name : '';
        }
        $data['technology_list'] = Technology::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('training.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'technology_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Training::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['technology_id'] = $request->technology_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['text'] = $request->text;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Training updated successfully.');
            return redirect()->route('training');
        }else{
            toastr()->warning('Training already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Training::where('id',$id)->delete();
        toastr()->success('Training deleted successfully.');
        return redirect()->route('training');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Training::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Training status change successfully.');
        return redirect()->route('training');
    }

    public function view(Request $request){
        $data = [];
        $data['training_id'] = $request->id;
        $data['details'] = Training::select(['trainings.*','technologies.name as technology_name'])
                            ->leftJoin('technologies','technologies.id', '=', 'trainings.technology_id')
                            ->where('trainings.id',$request->id)->first();

        $data['training_log'] = Training_log::select(['training_logs.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users','users.id', '=', 'training_logs.user_id')
                            ->where('training_id',$request->id)->get();

        $data['user_list'] = Training_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image','training_users.is_completed','training_users.created_at'])->leftJoin('users', 'training_users.user_id', '=', 'users.id')->where('training_id',$request->id)->get();

        return view('training.view',$data);
    }

    public function log_save(Request $request){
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

            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['training_id'] = $request->training_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            Training_log::create($saveData);

            toastr()->success('Training log added successfully.');
        }
        return back()->withInput();
    }

    public function completed(Request $request){
        $id = $request->id;

        $loginCheck = Training::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Training status change successfully.');
        return redirect()->route('training');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $training_id = isset($input['training_id'])?$input['training_id']:'';

        Training_user::where('training_id',$training_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'training_id'){

            }else{
                $insertData = [
                    "training_id"=>$training_id,
                    "user_id"=>$val
                ];
                Training_user::create($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
}
