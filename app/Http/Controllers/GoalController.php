<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Goal;
use App\Models\Goal_assign;
use App\Models\User;
use App\Models\Financial_year;
use App\Models\Task;

use DB;

class GoalController extends Controller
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

        $listQuery = Goal::select(['goals.*','financial_years.title as financial_year_title'])
                            ->leftJoin('financial_years', 'goals.financial_year_id', '=', 'financial_years.id');

        if ($companyId) {
            $listQuery->where('goals.company_id', $companyId);
        }
        if ($financialYearId) {
            $listQuery->where('goals.financial_year_id', $financialYearId);
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($listQuery, 'goals.status', $request);
        $search = $this->applyTableSearch($listQuery, ['goals.name', 'financial_years.title'], $request);

        $data['list'] = $listQuery->orderBy('goals.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::where('company_id',$companyId)->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];
        foreach($data['list'] as $key => $value){
            $value->users = Goal_assign::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'goal_assigns.user_id', '=', 'users.id')->where('goal_id',$value->id)->get();
        }

        $countBase = Goal::query();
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
        return view('goal.list',$data);
    }

    public function add(){
        $data = [];
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('goal.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Goal::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['status'] = $request->status;

            Goal::create($saveData);
            toastr()->success('Goal added successfully.');
            return redirect()->route('goal');
        }else{
            toastr()->warning('Goal already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['details'] = Goal::where('id',$request->id)->first();
        if($data['details']){
            $fy = Financial_year::where('id', $data['details']->financial_year_id)->first();
            $data['details']->financial_year_title = ($fy) ? $fy->title : '';
        }
        return view('goal.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Goal::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Goal updated successfully.');
            return redirect()->route('goal');
        }else{
            toastr()->warning('Goal already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Goal::where('id',$id)->delete();
        toastr()->success('Goal deleted successfully.');
        return redirect()->route('goal');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Goal::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Goal status change successfully.');
        return redirect()->route('goal');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $goal_id = isset($input['goal_id'])?$input['goal_id']:'';

        DB::table('goal_assigns')->where('goal_id',$goal_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'goal_id'){

            }else{
                $insertData = [
                    "goal_id"=>$goal_id,
                    "user_id"=>$val
                ];
                DB::table('goal_assigns')->insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }

    public function change_status(Request $request){
        $id = $request->id;

        $loginCheck = Goal::where('id',$request->id)->first();

        if($loginCheck){
            $task_count = Task::where('goal_id',$loginCheck->id)->where('tasks.company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->count();
            // dd($task_count);
            if($task_count == 0){
                if($loginCheck->is_completed == 1){
                    $loginCheck->update(["is_completed"=>0]);
                }else{
                    $loginCheck->update(["is_completed"=>1]);
                }
            }else{
                toastr()->error('Task not completed ');
                return redirect()->route('goal');
            }
        }

        toastr()->success('Goal status change successfully.');
        return redirect()->route('goal');
            
    }
    
}
