<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Sub_goal;
use App\Models\Sub_goal_assign;
use App\Models\Goal;
use App\Models\User;
use App\Models\Financial_year;
use App\Models\Task;

use DB;

class Sub_goalController extends Controller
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

        $listQuery = Sub_goal::select(['sub_goals.*','goals.name as goal_name','financial_years.title as financial_year_title'])
                    ->leftJoin('goals', 'goals.id', '=', 'sub_goals.goal_id')
                    ->leftJoin('financial_years', 'sub_goals.financial_year_id', '=', 'financial_years.id');

        if ($companyId) {
            $listQuery->where('sub_goals.company_id', $companyId);
        }
        if ($financialYearId) {
            $listQuery->where('sub_goals.financial_year_id', $financialYearId);
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($listQuery, 'sub_goals.status', $request);
        $search = $this->applyTableSearch($listQuery, ['sub_goals.name', 'goals.name', 'financial_years.title'], $request);

        $data['list'] = $listQuery->orderBy('sub_goals.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::where('company_id',$companyId)->where('status',1)->get();
        $data['freelancer_user'] = [];
        foreach($data['list'] as $key => $value){
            $value->users = Sub_goal_assign::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'sub_goal_assigns.user_id', '=', 'users.id')->where('sub_goal_id',$value->id)->get();
        }

        $countBase = Sub_goal::query();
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
        return view('sub_goal.list',$data);
    }

    public function add(){
        $data = [];
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('sub_goal.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Sub_goal::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['name'] = $request->name;
            $saveData['goal_id'] = $request->goal_id;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['status'] = $request->status;

            Sub_goal::create($saveData);
            toastr()->success('Milestone added successfully.');
            return redirect()->route('sub_goal');
        }else{
            toastr()->warning('Milestone already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Sub_goal::where('id',$request->id)->first();
        if($data['details']){
            $fy = Financial_year::where('id', $data['details']->financial_year_id)->first();
            $data['details']->financial_year_title = ($fy) ? $fy->title : '';

            $g = Goal::where('id', $data['details']->goal_id)->first();
            $data['details']->goal_name = ($g) ? $g->name : '';
        }
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['goal_list'] = Goal::where('company_id',session()->get('pmz_user_company_id'))->where('financial_year_id',$data['details']->financial_year_id)->where('status',1)->get();
        return view('sub_goal.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Sub_goal::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['name'] = $request->name;
            $saveData['goal_id'] = $request->goal_id;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Milestone updated successfully.');
            return redirect()->route('sub_goal');
        }else{
            toastr()->warning('Milestone already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Sub_goal::where('id',$id)->delete();
        toastr()->success('Milestone deleted successfully.');
        return redirect()->route('sub_goal');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Sub_goal::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Milestone status change successfully.');
        return redirect()->route('sub_goal');
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $sub_goal_id = isset($input['sub_goal_id'])?$input['sub_goal_id']:'';

        DB::table('sub_goal_assigns')->where('sub_goal_id',$sub_goal_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'sub_goal_id'){

            }else{
                $insertData = [
                    "sub_goal_id"=>$sub_goal_id,
                    "user_id"=>$val
                ];
                DB::table('sub_goal_assigns')->insert($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }

    public function change_status(Request $request){
        $id = $request->id;

        $loginCheck = Sub_goal::where('id',$request->id)->first();

        if($loginCheck){
            $task_count = Task::where('sub_goal_id',$loginCheck->id)->where('tasks.company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->count();
            // dd($task_count);
            if($task_count == 0){
                if($loginCheck->is_completed == 1){
                    $loginCheck->update(["is_completed"=>0]);
                }else{
                    $loginCheck->update(["is_completed"=>1]);
                }
            }else{
                toastr()->error('Task not completed ');
                return redirect()->route('sub_goal');
            }
        }

        toastr()->success('Milestone status change successfully.');
        return redirect()->route('sub_goal');
            
    }

    public function bulkComplete(Request $request){
        $ids = explode(',', $request->ids);

        // dd($ids);

        foreach($ids as $value){
            $task_count = Task::where('sub_goal_id',$value)->where('tasks.company_id',session()->get('pmz_user_company_id'))->where('is_completed',0)->count();

            if($task_count == 0){
                Sub_goal::where('id', $value)->update(['is_completed' => 1]);
            }
        }        
        toastr()->success('Milestone marked as completed.');
        return redirect()->route('sub_goal');
    }
    
}
