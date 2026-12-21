<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Carbon\Carbon;
use DateTime;

use App\Models\User;
use App\Models\User_leave;
use App\Models\Holiday;
use App\Models\Project_task;
use App\Models\Project_module_user;
use App\Models\User_time_sheet;
use App\Models\Project;
use App\Models\Project_user;
use App\Models\Financial_year;
use App\Models\Company_setting;
use App\Models\Project_change_request;

class ReportsController extends Controller
{

    public function getMonthWeekend($year,$month,$days){
        $begin  = new DateTime($year.'-'.$month.'-01');
        $end    = new DateTime($year.'-'.$month.'-'.$days);
        $returnCount = 0;
        while ($begin <= $end){
            if($begin->format("D") == "Sun" || $begin->format("D") == "Sat"){
                $returnCount = $returnCount + 1;
            }
            $begin->modify('+1 day');
        }
        return $returnCount;
    }
    
    public function getYearWeekend($start_date,$end_date,$weekOff){
        $begin  = new DateTime($start_date);
        $end    = new DateTime($end_date);
        $returnCount = 0;
        while ($begin <= $end){
            if(in_array($begin->format("D"), $weekOff)){
                $returnCount = $returnCount + 1;
            }
            $begin->modify('+1 day');
        }
        return $returnCount;
    }

    public function getDateDiffDay($start_date,$end_date){
        $date1=date_create($start_date);
        $date2=date_create($end_date);
        $diff=date_diff($date1,$date2);
        return $diff->days + 1;
    }

    public function month(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');

        $financialYearList = Financial_year::where('company_id', $companyId)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        $fy = null;
        if ($request->filled('financial_year_id')) {
            $fy = Financial_year::where('id', $request->financial_year_id)->first();
        }
        if (!$fy) {
            $fy = $financialYearList->firstWhere('is_default', 1) ?: $financialYearList->first();
        }

        $monthNum = (int) $request->input('month', date('m'));
        if ($monthNum < 1 || $monthNum > 12) {
            $monthNum = (int) date('m');
        }
        $data['month'] = str_pad($monthNum, 2, '0', STR_PAD_LEFT);

        $resolvedYear = (int) date('Y');
        if ($fy && $fy->start_date && $fy->end_date) {
            $cursor = Carbon::parse($fy->start_date)->startOfMonth();
            $fyEnd = Carbon::parse($fy->end_date)->startOfMonth();
            $found = false;
            while ($cursor <= $fyEnd) {
                if ((int) $cursor->month === $monthNum) {
                    $resolvedYear = (int) $cursor->year;
                    $found = true;
                    break;
                }
                $cursor->addMonth();
            }
            if (!$found) {
                $resolvedYear = (int) Carbon::parse($fy->start_date)->year;
            }
        } elseif ($request->filled('year')) {
            $resolvedYear = (int) $request->year;
        }

        $data['year'] = $resolvedYear;
        $data['financial_year_id'] = $fy ? $fy->id : '';
        $data['financial_year_details'] = $fy;
        $data['financial_year_list'] = $financialYearList;
        $data['days'] = (int) date('t', strtotime($resolvedYear . '-' . $data['month'] . '-01'));
        $data['start_date'] = $resolvedYear . '-' . $data['month'] . '-01';
        $data['end_date'] = $resolvedYear . '-' . $data['month'] . '-' . str_pad($data['days'], 2, '0', STR_PAD_LEFT);

        $query = User::select(['id','first_name','last_name'])->where('company_id', $companyId)->where('status',1);
        $data['total_employees'] = (clone $query)->count();

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['first_name', 'last_name'], $request);
        $data['list'] = $query->orderBy('first_name', 'ASC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        $holidayQuery = Holiday::where('status',1)
            ->where('company_id', $companyId)
            ->where('t_start', '<=', $data['end_date'])
            ->where('t_end', '>=', $data['start_date']);
        if ($fy) {
            $holidayQuery->where(function ($q) use ($fy) {
                $q->where('financial_year_id', $fy->id)
                  ->orWhereNull('financial_year_id');
            });
        }
        $holiday_detail = $holidayQuery->get();

        $data['total_holiday'] = 0;
        $data['total_weekend'] = $this->getMonthWeekend($data['year'], $data['month'], $data['days']);
        $monthStartTs = strtotime($data['start_date']);
        $monthEndTs = strtotime($data['end_date']);
        foreach($holiday_detail as $key=>$value){
            $t_start = max(strtotime($value->t_start), $monthStartTs);
            $t_end = min(strtotime($value->t_end), $monthEndTs);
            if ($t_end >= $t_start) {
                $days = (($t_end - $t_start) / 86400) + 1;
                $data['total_holiday'] = $data['total_holiday'] + $days;
            }
        }
        $data['total_day'] = max(0, $data['days'] - $data['total_holiday'] - $data['total_weekend']);
        foreach($data['list'] as $key=>$value){
            $user_leave_detial = User_leave::where('user_id',$value->id)->where('status',1)->get();
            $task_detial = User_time_sheet::where('sheet_date','>=',$data['start_date'])->where('sheet_date','<=',$data['end_date'])->where('user_id',$value->id)->get();
            $total_hour = 0;
            $total_minute = 0;
            foreach($task_detial as $taskItem){
                $total_hour = $total_hour + $taskItem->hours;
                $total_minute = $total_minute + $taskItem->minutes;
            }
            $total_hour = $total_hour + (int) ($total_minute/60);
            $total_minute = ($total_minute%60);

            $value->allocation = 1;
            $value->total_hour = $total_hour;
            $value->total_minute = $total_minute;

        }

        // dd($data);
        return view('reports.month',$data);
    }

    public function year(Request $request){
        $input = $request->all();
        // dd($input);
        $data = [];
        if($request->financial_year_id){
            $data['financial_year_details'] = Financial_year::where('id',$request->financial_year_id)->first();
        }else{
            $data['financial_year_details'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('is_default',1)->orderBy('id','DESC')->first();
        }
        $data['financial_year_id'] = $request->financial_year_id;
        $data['start_date'] = $data['financial_year_details']->start_date;
        $data['end_date'] = $data['financial_year_details']->end_date;

        $data['list'] = User::select(['id','first_name','last_name','email'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('join_date', '<', $data['end_date'])->get();

        $holiday_detail = Holiday::where('status',1)->where('company_id',session()->get('pmz_user_company_id'))->where('financial_year_id', $data['financial_year_details']->id)->get();
        $company_settings = Company_setting::where('company_id',session()->get('pmz_user_company_id'))->first();
        
        $months = [];
        $date = Carbon::parse($data['start_date'])->startOfMonth();
        $end = Carbon::parse($data['end_date'])->startOfMonth();

        while ($date <= $end) {
            $months[] = [
                'name'=>$date->format('F'),
                "id"=>$date->format('m'),
                'year' => (int) $date->format('Y'),
                'start_date' => $date->copy()->startOfMonth()->format('Y-m-d'),
                'end_date' => $date->copy()->endOfMonth()->format('Y-m-d')
            ];
            $date->addMonth();
        }
        $data['months'] = $months;
        $weekOff = [];
        $data['total_work_hour'] = 0;
        $data['total_allocation_leave'] = 0;
        if($company_settings){
            if($company_settings->is_sunday_off){
                array_push($weekOff,'Sun');
            }
            if($company_settings->is_monday_off){
                array_push($weekOff,'Mon');
            }
            if($company_settings->is_tuesday_off){
                array_push($weekOff,'Tue');
            }
            if($company_settings->is_wednesday_off){
                array_push($weekOff,'Wed');
            }
            if($company_settings->is_thursday_off){
                array_push($weekOff,'Thu');
            }
            if($company_settings->is_friday_off){
                array_push($weekOff,'Fri');
            }
            if($company_settings->is_saturday_off){
                array_push($weekOff,'Sat');
            }

            $data['total_work_hour'] = $company_settings->work_hour;
            $data['total_allocation_leave'] = ($company_settings->casual_leave + $company_settings->sick_leave) * $company_settings->work_hour;
        }
        $data['total_holiday'] = 0;
        $data['total_weekend'] = $this->getYearWeekend($data['start_date'],$data['end_date'],$weekOff);
        $data['days'] = (int) $this->getDateDiffDay($data['start_date'],$data['end_date']);
        foreach($holiday_detail as $key=>$value){
            $t_start = strtotime($value->t_start);
            $t_end = strtotime($value->t_end);

            $secs = ($t_end - $t_start);

            $days = ($secs / 86400) + 1;
            // dd($days);
            $data['total_holiday'] = $data['total_holiday'] + (int) $days;
        }
        // dd($data);
        $data['total_day'] = $data['days'] - $data['total_holiday'] - $data['total_weekend'];

        foreach($data['list'] as $key=>$value){

            $data['list'][$key]->holiday_not_taken = 0;
            foreach($holiday_detail as $val){
                $start = \Carbon\Carbon::parse($val->t_start);
                $end   = \Carbon\Carbon::parse($val->t_end);

                // Days where timesheet exists
                $taken_days = User_time_sheet::where('user_id', $value->id)
                    ->whereBetween('sheet_date', [
                        $start->format('Y-m-d'),
                        $end->format('Y-m-d')
                    ])
                    ->distinct('sheet_date')
                    ->count('sheet_date');

                // Holiday days not taken
                $data['list'][$key]->holiday_not_taken += $taken_days;

            }

            $data['list'][$key]->allocation = 0;

            $project_module_user = Project_module_user::select(['project_modules.total_hours'])
                                ->leftJoin('project_modules', 'project_modules.id', '=', 'project_module_users.project_module_id')
                                ->where('project_module_users.user_id',$value->id)->sum('total_hours');

            $project_change_request = Project_change_request::select(['project_change_requests.hours'])
                                ->where('project_change_requests.assign_user_id',$value->id)->sum('hours');

            $data['list'][$key]->allocation = $project_module_user+$project_change_request;
            // dd($project_module_user);
            $user_leave_detail = User_leave::where('user_id', $value->id)
                ->where('status', 1)
                ->whereDate('from_date', '<=', $data['end_date'])
                ->whereDate('to_date', '>=', $data['start_date'])
                ->get();

            $total_leave_days = 0;

            foreach ($user_leave_detail as $leave) {
                $leave_start = max(
                    strtotime($leave->from_date),
                    strtotime($data['start_date'])
                );

                $leave_end = min(
                    strtotime($leave->to_date),
                    strtotime($data['end_date'])
                );

                $total_leave_days += floor(
                    ($leave_end - $leave_start) / 86400
                ) + 1;
            }

            $data['list'][$key]->user_leave = $total_leave_days * $data['total_work_hour'];

            $task_detial = User_time_sheet::where('sheet_date','>=',$data['start_date'])->where('sheet_date','<=',$data['end_date'])->where('user_id',$value->id)->get();
            $total_hour = 0;
            $total_minute = 0;
            foreach($task_detial as $val){
                $total_hour = $total_hour + $val->hours;
                $total_minute = $total_minute + $val->minutes;
            }
            $total_hour = $total_hour + (int) ($total_minute/60);
            $total_minute = ($total_minute%60);

            
            $data['list'][$key]->total_hour = $total_hour;
            $data['list'][$key]->total_minute = $total_minute;
            $month = [];
            foreach($months as $val){
                $month[$val['id']]['off_day'] = $this->getYearWeekend($val['start_date'],$val['end_date'],$weekOff);
                $month[$val['id']]['month_day'] = $this->getDateDiffDay($val['start_date'],$val['end_date']);
                $month[$val['id']]['tw_hours'] = $month[$val['id']]['month_day'] - $month[$val['id']]['off_day'];

                $project_module_user = Project_module_user::select(['project_modules.total_hours'])
                                ->leftJoin('project_modules', 'project_modules.id', '=', 'project_module_users.project_module_id')
                                ->where('project_module_users.user_id',$value->id)
                                ->whereDate('project_modules.start_date', '<=', $val['end_date'])
                                ->whereDate('project_modules.end_date', '>=', $val['start_date'])
                                ->sum('total_hours');

                $project_change_request = Project_change_request::select(['project_change_requests.hours'])
                                    ->where('project_change_requests.assign_user_id',$value->id)
                                    ->where('created_at','>=',$val['start_date'])->where('created_at','<=',$val['end_date'])->sum('hours');

                $month[$val['id']]['allocation'] = $project_module_user+$project_change_request;

                $task_detial = User_time_sheet::where('sheet_date','>=',$val['start_date'])->where('sheet_date','<=',$val['end_date'])->where('user_id',$value->id)->get();

                $total_hour = 0;
                $total_minute = 0;
                foreach($task_detial as $val1){
                    $total_hour = $total_hour + $val1->hours;
                    $total_minute = $total_minute + $val1->minutes;
                }
                $total_hour = $total_hour + (int) ($total_minute/60);
                $total_minute = ($total_minute%60);

                $month[$val['id']]['total_hour'] = $total_hour;
                $month[$val['id']]['total_minute'] = $total_minute;

                $user_leave_detail = User_leave::where('user_id', $value->id)
                    ->where('status', 1)
                    ->whereDate('from_date', '<=', $val['end_date'])
                    ->whereDate('to_date', '>=', $val['start_date'])
                    ->get();

                $total_leave_days = 0;

                foreach ($user_leave_detail as $leave) {
                    $leave_start = max(
                        strtotime($leave->from_date),
                        strtotime($val['start_date'])
                    );

                    $leave_end = min(
                        strtotime($leave->to_date),
                        strtotime($val['end_date'])
                    );

                    $total_leave_days += floor(
                        ($leave_end - $leave_start) / 86400
                    ) + 1;
                }

                $month[$val['id']]['user_leave'] = $total_leave_days * $data['total_work_hour'];

            }
            // dd($month);
            $data['list'][$key]->months = $month;
        }
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->orderBy('id','DESC')->get();
        // dd($data['list']);
        return view('reports.year',$data);
    }

    public function project(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');

        $financialYearList = Financial_year::where('company_id', $companyId)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        $fy = null;
        if ($request->filled('financial_year_id')) {
            $fy = Financial_year::where('id', $request->financial_year_id)->first();
        }
        if (!$fy) {
            $fy = $financialYearList->firstWhere('is_default', 1) ?: $financialYearList->first();
        }

        if ($fy && $fy->start_date && $fy->end_date) {
            $data['start_date'] = $fy->start_date;
            $data['end_date'] = $fy->end_date;
            $data['year'] = (int) Carbon::parse($fy->start_date)->year;
        } else {
            $y = $request->filled('year') ? (int) $request->year : (int) date('Y');
            $data['start_date'] = $y . '-04-01';
            $data['end_date'] = ($y + 1) . '-03-31';
            $data['year'] = $y;
        }

        $data['start_year'] = $data['year'];
        $data['end_year'] = $data['year'] + 1;
        $data['financial_year_id'] = $fy ? $fy->id : '';
        $data['financial_year_details'] = $fy;
        $data['financial_year_list'] = $financialYearList;

        $query = Project::select(['projects.*','products.name as product_name'])
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('projects.company_id', $companyId)
                                ->where('projects.status',1)
                                ->where(function ($q) use ($data) {
                                    $q->whereNull('projects.start_date')
                                      ->orWhere('projects.start_date', '<=', $data['end_date']);
                                });

        $allProjects = (clone $query)->get();
        $data['total_projects'] = $allProjects->count();
        $allIds = $allProjects->pluck('id')->all();
        $data['stat_total_emp'] = empty($allIds) ? 0 : Project_user::whereIn('project_id', $allIds)->count();
        $sumHour = empty($allIds) ? 0 : (int) User_time_sheet::whereIn('project_id', $allIds)
            ->where('sheet_date', '>=', $data['start_date'])
            ->where('sheet_date', '<=', $data['end_date'])
            ->sum('hours');
        $sumMin = empty($allIds) ? 0 : (int) User_time_sheet::whereIn('project_id', $allIds)
            ->where('sheet_date', '>=', $data['start_date'])
            ->where('sheet_date', '<=', $data['end_date'])
            ->sum('minutes');
        $data['stat_sum_hour'] = $sumHour + (int) ($sumMin / 60);

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['projects.project_name', 'products.name', 'projects.project_type'], $request);
        $data['list'] = $query->orderBy('projects.id', 'DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;

        foreach($data['list'] as $key => $value){
            $value->user_list = Project_user::select(['users.*'])->leftJoin('users', 'users.id', '=', 'project_users.user_id')->where('project_users.project_id',$value->id)->orderBy('users.first_name','DESC')->get();

            $task_detial = User_time_sheet::where('project_id',$value->id)
                ->where('sheet_date', '>=', $data['start_date'])
                ->where('sheet_date', '<=', $data['end_date'])
                ->get();
            $total_hour = 0;
            $total_minute = 0;
            foreach($task_detial as $taskItem){
                $total_hour = $total_hour + $taskItem->hours;
                $total_minute = $total_minute + $taskItem->minutes;
            }
            $total_hour = $total_hour + (int) ($total_minute/60);
            $total_minute = ($total_minute%60);

            $value->allocation = 1;
            $value->total_hour = $total_hour;
            $value->total_minute = $total_minute;
        }
        // dd($data['list']);
        return view('reports.project',$data);
    }

    
}
