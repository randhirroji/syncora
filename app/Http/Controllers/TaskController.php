<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Task;
use App\Models\Task_assign;
use App\Models\Financial_year;
use App\Models\Goal;
use App\Models\Sub_goal;
use App\Models\User;

use DB;

class TaskController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $financialYearId = $request->financial_year_id;

        $data['financial_year_id'] = $financialYearId;
        $data['financial_year_list'] = Financial_year::when($companyId, function ($q) use ($companyId) {
                        $q->where('company_id', $companyId);
                    })
                    ->where('status', 1)
                    ->orderBy('start_date', 'DESC')
                    ->get();

        $listQuery = Task::select(['tasks.*','goals.name as goal_name','sub_goals.name as sub_goal_name','financial_years.title as financial_year_title'])
                    ->leftJoin('sub_goals', 'sub_goals.id', '=', 'tasks.sub_goal_id')
                    ->leftJoin('goals', 'goals.id', '=', 'tasks.goal_id')
                    ->leftJoin('financial_years', 'financial_years.id', '=', 'tasks.financial_year_id');

        if ($companyId) {
            $listQuery->where('tasks.company_id', $companyId);
        }
        if ($financialYearId) {
            $listQuery->where('tasks.financial_year_id', $financialYearId);
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($listQuery, 'tasks.status', $request);
        $search = $this->applyTableSearch($listQuery, ['tasks.task', 'sub_goals.name', 'goals.name', 'financial_years.title'], $request);

        $data['list'] = $listQuery->orderBy('tasks.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::where('company_id',$companyId)->where('status',1)->get();
        $data['freelancer_user'] = [];
        foreach($data['list'] as $key => $value){
            $value->users = Task_assign::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'task_assigns.user_id', '=', 'users.id')->where('task_id',$value->id)->get();
        }

        $countBase = Task::query();
        if ($companyId) {
            $countBase->where('company_id', $companyId);
        }
        if ($financialYearId) {
            $countBase->where('financial_year_id', $financialYearId);
        }

        $data['total_count'] = (clone $countBase)->count();
        $data['active_count'] = (clone $countBase)->where('status',1)->count();
        $data['completed_count'] = (clone $countBase)->where('is_completed',1)->count();
        $data['progress_count'] = (clone $countBase)->where('is_completed',0)->count();
        return view('task.list',$data);
    }

    public function add(){
        $data = [];
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['goal_list'] = Goal::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        return view('task.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'task' => 'required'
                        ]);

        $input = $request->all();
        // $loginCheck = Task::where('name',$request->name)->first();

        if (1){
            //users

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['goal_id'] = $request->goal_id;
            $saveData['sub_goal_id'] = $request->sub_goal_id;
            $saveData['task'] = $request->task;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Task::create($saveData);

            // $users = $request->users;
            // $insertData = [];

            // foreach($users as $value){
            //     $insertData['user_id'] = $value;
            // }
        
            toastr()->success('Task added successfully.');
            return redirect()->route('task');
        }else{
            toastr()->warning('Task already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Task::where('id',$request->id)->first();
        if($data['details']){
            $fy = Financial_year::where('id', $data['details']->financial_year_id)->first();
            $data['details']->financial_year_title = ($fy) ? $fy->title : '';

            $g = Goal::where('id', $data['details']->goal_id)->first();
            $data['details']->goal_name = ($g) ? $g->name : '';

            $sg = Sub_goal::where('id', $data['details']->sub_goal_id)->first();
            $data['details']->sub_goal_name = ($sg) ? $sg->name : '';
        }
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['goal_list'] = Goal::where('company_id',session()->get('pmz_user_company_id'))->where('financial_year_id',$data['details']->financial_year_id)->where('status',1)->get();
        $data['sub_goal_list'] = Sub_goal::where('goal_id',$data['details']->goal_id)->where('status',1)->get();

        $data['user_list'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        
        return view('task.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'task' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Task::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['goal_id'] = $request->goal_id;
            $saveData['sub_goal_id'] = $request->sub_goal_id;
            $saveData['task'] = $request->task;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Task updated successfully.');
            return redirect()->route('task');
        }else{
            toastr()->warning('Task already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Task::where('id',$id)->delete();
        toastr()->success('Task deleted successfully.');
        return redirect()->route('task');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Task::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Task status change successfully.');
        return redirect()->route('task');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $task_id = isset($input['task_id'])?$input['task_id']:'';

        DB::table('task_assigns')->where('task_id',$task_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'task_id'){

            }else{
                $insertData = [
                    "task_id"=>$task_id,
                    "user_id"=>$val
                ];
                DB::table('task_assigns')->insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
    

    public function change_status(Request $request){
        $id = $request->id;

        $loginCheck = Task::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed == 1){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Task status change successfully.');
        return redirect()->route('task');
            
    }

    public function bulkComplete(Request $request){
        $ids = explode(',', $request->ids);

        Task::whereIn('id', $ids)->update(['is_completed' => 1]);
        
        toastr()->success('Tasks marked as completed.');
        return redirect()->route('task');
    }
}
