<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Financial_year;
use App\Models\Goal;
use App\Models\Goal_assign;
use App\Models\Sub_goal;
use App\Models\Sub_goal_assign;
use App\Models\Task;
use App\Models\Task_assign;
use App\Models\User;

use DB;

class Goal_dashbaordController extends Controller
{

    private function getDashboardCounts(?int $companyId): array
    {
        return [
            'goal_count' => Goal::where('company_id', $companyId)->where('status', 1)->count(),
            'sub_goal_count' => Sub_goal::where('company_id', $companyId)->where('status', 1)->count(),
            'task_count' => Task::where('company_id', $companyId)->where('status', 1)->where('is_completed', 1)->count(),
            'pending_task_count' => Task::where('company_id', $companyId)->where('status', 1)->where('is_completed', 0)->count(),
        ];
    }

    private function enrichGoals($goals)
    {
        if ($goals->isEmpty()) {
            return $goals;
        }
        $goalIds = $goals->pluck('id')->all();
        $subGoalCounts = Sub_goal::whereIn('goal_id', $goalIds)
            ->where('status', 1)
            ->select('goal_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('goal_id')
            ->pluck('cnt', 'goal_id');

        $taskCounts = Task::whereIn('goal_id', $goalIds)
            ->where('status', 1)
            ->select(
                'goal_id',
                DB::raw('COUNT(*) as total_cnt'),
                DB::raw('SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_cnt')
            )
            ->groupBy('goal_id')
            ->get()
            ->keyBy('goal_id');

        foreach ($goals as $goal) {
            $goal->sub_goal_count = (int) ($subGoalCounts[$goal->id] ?? 0);
            $t = $taskCounts[$goal->id] ?? null;
            $goal->task_count = $t ? (int) $t->total_cnt : 0;
            $goal->completed_count = $t ? (int) $t->completed_cnt : 0;
        }
        return $goals;
    }

    private function enrichSubGoals($subGoals)
    {
        if ($subGoals->isEmpty()) {
            return $subGoals;
        }
        $subGoalIds = $subGoals->pluck('id')->all();
        $taskCounts = Task::whereIn('sub_goal_id', $subGoalIds)
            ->where('status', 1)
            ->select(
                'sub_goal_id',
                DB::raw('COUNT(*) as total_cnt'),
                DB::raw('SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) as completed_cnt')
            )
            ->groupBy('sub_goal_id')
            ->get()
            ->keyBy('sub_goal_id');

        foreach ($subGoals as $subGoal) {
            $t = $taskCounts[$subGoal->id] ?? null;
            $subGoal->task_count = $t ? (int) $t->total_cnt : 0;
            $subGoal->completed_count = $t ? (int) $t->completed_cnt : 0;
        }
        return $subGoals;
    }

    public function dashboard(){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $data['financial_year_list'] = Financial_year::when($companyId, function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->where('status', 1)
            ->orderBy('is_default', 'DESC')
            ->orderBy('start_date', 'DESC')
            ->get();

        $data['goal_list'] = $this->enrichGoals(
            Goal::where('company_id', $companyId)->where('status', 1)->orderBy('name', 'ASC')->get()
        );
        $data['sub_goal_list'] = collect();
        $data['task_list'] = collect();

        if(count($data['goal_list']) > 0){
            $data['sub_goal_list'] = $this->enrichSubGoals(
                Sub_goal::where('goal_id', $data['goal_list'][0]->id)->where('status', 1)->orderBy('name', 'ASC')->get()
            );
            if(count($data['sub_goal_list']) > 0){
                $data['task_list'] = Task::where('sub_goal_id', $data['sub_goal_list'][0]->id)->where('status', 1)->orderBy('task', 'ASC')->get();
            }
        }
        $data = array_merge($data, $this->getDashboardCounts($companyId));
        return view('goal.dashboard',$data);
    }
    
    public function sub_goal(Request $request){
        $goal_id = $request->goal_id;
        $data = [];
        $data['task_list'] = [];
        $data['sub_goal_list'] = $this->enrichSubGoals(
            Sub_goal::where('goal_id', $goal_id)->where('status', 1)->orderBy('name', 'ASC')->get()
        );
        if(count($data['sub_goal_list']) > 0){
            $data['task_list'] = Task::where('sub_goal_id', $data['sub_goal_list'][0]->id)->where('status', 1)->orderBy('task', 'ASC')->get();
        }
        return response()->json($data);
    }
    
    public function task(Request $request){
        $sub_goal_id = $request->sub_goal_id;
        $data = [];
        $data['task_list'] = Task::where('sub_goal_id', $sub_goal_id)->where('status', 1)->orderBy('task', 'ASC')->get();
        return response()->json($data);
    }

    public function goal_add(Request $request)
    {
        $companyId = session()->get('pmz_user_company_id');
        $name = trim((string) $request->name);
        $startDate = trim((string) $request->start_date);
        $endDate = trim((string) $request->end_date);
        $financialYearId = $request->financial_year_id ?: null;

        if ($name === '' || $startDate === '' || $endDate === '') {
            return response()->json([
                'status' => 422,
                'message' => 'Please fill all required fields.',
            ]);
        }

        $exists = Goal::where('name', $name)
            ->when($companyId, function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->first();

        if ($exists) {
            return response()->json([
                'status' => 201,
                'message' => 'Goal already exist.',
            ]);
        }

        $goal = Goal::create([
            'company_id' => $companyId,
            'financial_year_id' => $financialYearId,
            'name' => $name,
            'description' => $request->description,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_completed' => 0,
            'status' => 1,
        ]);

        $goalList = $this->enrichGoals(
            Goal::where('company_id', $companyId)->where('status', 1)->orderBy('name', 'ASC')->get()
        );

        return response()->json([
            'status' => 200,
            'latest_data' => $goal,
            'goal_list' => $goalList,
            'sub_goal_list' => [],
            'task_list' => [],
            'counts' => $this->getDashboardCounts($companyId),
        ]);
    }

    public function sub_goal_add(Request $request)
    {
        $companyId = session()->get('pmz_user_company_id');
        $goalId = $request->goal_id;
        $name = trim((string) $request->name);
        $startDate = trim((string) $request->start_date);
        $endDate = trim((string) $request->end_date);

        $goal = Goal::where('id', $goalId)
            ->when($companyId, function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->first();

        if (!$goal) {
            return response()->json([
                'status' => 422,
                'message' => 'Please select a valid goal first.',
            ]);
        }

        if ($name === '' || $startDate === '' || $endDate === '') {
            return response()->json([
                'status' => 422,
                'message' => 'Please fill all required fields.',
            ]);
        }

        $exists = Sub_goal::where('name', $name)
            ->when($companyId, function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->first();

        if ($exists) {
            return response()->json([
                'status' => 201,
                'message' => 'Sub goal already exist.',
            ]);
        }

        $subGoal = Sub_goal::create([
            'company_id' => $companyId,
            'financial_year_id' => $request->financial_year_id ?: $goal->financial_year_id,
            'goal_id' => $goal->id,
            'name' => $name,
            'description' => $request->description,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_completed' => 0,
            'status' => 1,
        ]);

        $subGoalList = $this->enrichSubGoals(
            Sub_goal::where('goal_id', $goal->id)->where('status', 1)->orderBy('name', 'ASC')->get()
        );
        $goalWithStats = $this->enrichGoals(collect([$goal]))->first();

        return response()->json([
            'status' => 200,
            'latest_data' => $subGoal,
            'sub_goal_list' => $subGoalList,
            'task_list' => [],
            'goal_stats' => $goalWithStats,
            'counts' => $this->getDashboardCounts($companyId),
        ]);
    }

    public function task_add(Request $request)
    {
        $companyId = session()->get('pmz_user_company_id');
        $subGoalId = $request->sub_goal_id;
        $taskName = trim((string) $request->task);
        $startDate = trim((string) $request->start_date);
        $endDate = trim((string) $request->end_date);

        $subGoal = Sub_goal::where('id', $subGoalId)
            ->when($companyId, function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->first();

        if (!$subGoal) {
            return response()->json([
                'status' => 422,
                'message' => 'Please select a valid sub goal first.',
            ]);
        }

        if ($taskName === '' || $startDate === '' || $endDate === '') {
            return response()->json([
                'status' => 422,
                'message' => 'Please fill all required fields.',
            ]);
        }

        $task = Task::create([
            'company_id' => $companyId,
            'financial_year_id' => $request->financial_year_id ?: $subGoal->financial_year_id,
            'goal_id' => $subGoal->goal_id,
            'sub_goal_id' => $subGoal->id,
            'task' => $taskName,
            'description' => $request->description,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_completed' => 0,
            'status' => 1,
        ]);

        $taskList = Task::where('sub_goal_id', $subGoal->id)->where('status', 1)->orderBy('task', 'ASC')->get();
        $goal = Goal::find($subGoal->goal_id);
        $goalWithStats = $goal ? $this->enrichGoals(collect([$goal]))->first() : null;
        $subGoalWithStats = $this->enrichSubGoals(collect([$subGoal]))->first();

        return response()->json([
            'status' => 200,
            'latest_data' => $task,
            'task_list' => $taskList,
            'goal_stats' => $goalWithStats,
            'sub_goal_stats' => $subGoalWithStats,
            'counts' => $this->getDashboardCounts($companyId),
        ]);
    }

    
    
}
