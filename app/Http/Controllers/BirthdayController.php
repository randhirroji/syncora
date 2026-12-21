<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Carbon\Carbon;
use App\Models\Branch;
use App\Models\User;
use DB;

use App\Models\User_expense;

class BirthdayController extends Controller
{

    public function user_expenses(Request $request){
        $data = [];
        $query = User_expense::select(['user_expenses.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users', 'users.id', '=', 'user_expenses.user_id')
                            ->where('user_expenses.company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_expenses.status', $request);
        $search = $this->applyTableSearch($query, ['user_expenses.title', 'user_expenses.price', 'user_expenses.date', 'users.first_name', 'users.last_name'], $request);
        $data['list'] = $query->orderBy('user_expenses.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = User_expense::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = User_expense::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = User_expense::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();

        return view('birthday.user_expenses',$data);
    }

    public function user_expenses_change_status(Request $request){
        $id = $request->id;

        $loginCheck = User_expense::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Expense status change successfully.');
        return redirect()->route('user_expenses');
    }

    public function user_expenses_is_approved(Request $request){
        $id = $request->id;

        $loginCheck = User_expense::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_approved){
                $loginCheck->update(["is_approved"=>0]);
            }else{
                $loginCheck->update(["is_approved"=>1]);
            }
        }

        toastr()->success('Expense approved successfully.');
        return redirect()->route('user_expenses');
    }

    private function resolveNextBirthday(?string $dobValue): ?Carbon
    {
        if (empty($dobValue)) {
            return null;
        }

        try {
            $dob = Carbon::parse($dobValue);
        } catch (\Throwable $e) {
            return null;
        }

        $today = Carbon::today();
        $year = $today->year;
        $day = ($dob->month === 2 && $dob->day === 29 && !Carbon::create($year)->isLeapYear()) ? 28 : $dob->day;
        $nextBirthday = Carbon::create($year, $dob->month, $day)->startOfDay();

        if ($nextBirthday->lt($today)) {
            $nextYear = $year + 1;
            $nextDay = ($dob->month === 2 && $dob->day === 29 && !Carbon::create($nextYear)->isLeapYear()) ? 28 : $dob->day;
            $nextBirthday = Carbon::create($nextYear, $dob->month, $nextDay)->startOfDay();
        }

        return $nextBirthday;
    }

    public function list(Request $request){
        $data = [];

        $company_id = session()->get('pmz_user_company_id');
        $period = (string) $request->input('period', '');
        $branch_id = $request->input('branch_id', '');

        $today = Carbon::today();

        $todayBirthdayQuery = User::select(['dob','users.id','users.branch_id','title','first_name','middle_name','last_name','profile_image','branches.name as branch_name'])
            ->leftJoin('branches', 'branches.id', '=', 'users.branch_id')
            ->whereNotNull('users.dob')
            ->where('users.status',1)->where('users.is_update',1)->where('users.is_verified',1)
            ->whereMonth('dob', $today->format('m'))->whereDay('dob', $today->format('d'));

        $upcomingQuery = User::select(['dob','users.id','users.branch_id','title','first_name','middle_name','last_name','profile_image','branches.name as branch_name'])
            ->leftJoin('branches', 'branches.id', '=', 'users.branch_id')
            ->whereNotNull('users.dob')
            ->where('users.status',1)->where('users.is_update',1)->where('users.is_verified',1)
            ->where(function($query) use ($today) {
                $query->whereMonth('dob', '!=', $today->format('m'))
                      ->orWhereDay('dob', '!=', $today->format('d'));
            });

        $branchQuery = Branch::where('status', 1);

        if($company_id){
            $todayBirthdayQuery->where("users.company_id",$company_id);
            $upcomingQuery->where("users.company_id",$company_id);
            $branchQuery->where("company_id", $company_id);
        }

        if ($branch_id !== '' && $branch_id !== null) {
            $upcomingQuery->where('users.branch_id', $branch_id);
        }

        $data['today_birthday'] = $todayBirthdayQuery->get();
        $data['branch_list'] = $branchQuery->orderBy('name', 'ASC')->get();
        $data['period'] = $period;
        $data['branch_id'] = $branch_id;

        $nextMonthDate = $today->copy()->addMonthNoOverflow();

        $data['birthday_list'] = $upcomingQuery->get()
            ->map(function ($employee) use ($today) {
                $nextBirthday = $this->resolveNextBirthday($employee->dob);
                $employee->next_birthday = $nextBirthday;
                $employee->days_remaining = $nextBirthday ? $today->diffInDays($nextBirthday) : null;
                return $employee;
            })
            ->filter(function ($employee) use ($period, $today, $nextMonthDate) {
                if (!$employee->next_birthday) {
                    return false;
                }

                switch ($period) {
                    case 'next_7_days':
                        return $employee->days_remaining >= 0 && $employee->days_remaining <= 7;
                    case 'next_30_days':
                        return $employee->days_remaining >= 0 && $employee->days_remaining <= 30;
                    case 'this_month':
                        return $employee->next_birthday->year === $today->year
                            && $employee->next_birthday->month === $today->month;
                    case 'next_month':
                        return $employee->next_birthday->year === $nextMonthDate->year
                            && $employee->next_birthday->month === $nextMonthDate->month;
                    default:
                        return true;
                }
            })
            ->sortBy('days_remaining')
            ->values();

        $data['today_birthday_count'] = count($data['today_birthday']);
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek   = Carbon::now()->endOfWeek();

        $companyEmployees = User::where('company_id', $company_id)
            ->whereNotNull('users.dob')
            ->where('users.status',1)->where('users.is_update',1)->where('users.is_verified',1)
            ->get();

        $data['this_week_count'] = $companyEmployees
            ->filter(function ($employee) use ($startOfWeek, $endOfWeek) {
                $dob = Carbon::parse($employee->dob);

                $birthdayThisYear = Carbon::create(
                    now()->year,
                    $dob->month,
                    ($dob->month === 2 && $dob->day === 29 && !Carbon::create(now()->year)->isLeapYear()) ? 28 : $dob->day
                );

                return $birthdayThisYear->between($startOfWeek, $endOfWeek);
            })
            ->count();

        $data['this_month_count'] = User::where('company_id', $company_id)
            ->whereNotNull('users.dob')
            ->where('users.status',1)->where('users.is_update',1)->where('users.is_verified',1)
            ->whereMonth('users.dob', date('m'))->count();

        return view('birthday.list',$data);
    }

   
    
}
