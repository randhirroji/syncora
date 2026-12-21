<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use DB;

use App\Models\Project;
use App\Models\User;
use App\Models\User_leave;

class LeaveController extends Controller
{

     public function list(Request $request){
        $data = [];

        if(session()->get('pmz_user_type') == 'company'){
            $companyId = session()->get('pmz_user_company_id') ?: session()->get('pmz_user_id');
            $query = User_leave::where('company_id', $companyId);
        }else{
            $query = User_leave::where('user_id',session()->get('pmz_user_id'));
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request, ['1', '2', '0']);
        $search = $this->applyTableSearch($query, ['leave_reason', 'from_date', 'to_date', 'accept_comment'], $request);

        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('leave.list',$data);
    }

    private function paginateCompanyLeaves(array $statuses, Request $request): array
    {
        $companyId = session()->get('pmz_user_company_id') ?: session()->get('pmz_user_id');
        $leaveType = (string) $request->input('leave_type', '');
        $month = (string) $request->input('month', '');

        $query = User_leave::select(['user_leaves.*','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])
            ->leftJoin('users', 'user_leaves.user_id', '=', 'users.id')
            ->where('user_leaves.company_id',$companyId)
            ->whereIn('user_leaves.status',$statuses);

        if ($leaveType !== '') {
            $query->where('user_leaves.leave_type', $leaveType);
        }

        if ($month !== '' && (int) $month >= 1 && (int) $month <= 12) {
            $paddedMonth = str_pad((string) ((int) $month), 2, '0', STR_PAD_LEFT);
            $query->where(function ($q) use ($paddedMonth) {
                $q->whereMonth('user_leaves.from_date', $paddedMonth)
                  ->orWhereMonth('user_leaves.to_date', $paddedMonth);
            });
        }

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['users.first_name', 'users.middle_name', 'users.last_name', 'user_leaves.leave_reason', 'user_leaves.from_date', 'user_leaves.to_date', 'user_leaves.accept_comment'], $request);

        return [
            'list' => $query->orderBy('user_leaves.created_at','DESC')->paginate($perPage)->withQueryString(),
            'search' => $search,
            'per_page' => $perPage,
            'leave_type' => $leaveType,
            'month' => $month !== '' ? (string) ((int) $month) : '',
            'total_count' => User_leave::where('company_id',$companyId)->count(),
            'pending_count' => User_leave::where('company_id',$companyId)->where('status',2)->count(),
            'approved_count' => User_leave::where('company_id',$companyId)->where('status',1)->count(),
            'rejected_count' => User_leave::where('company_id',$companyId)->where('status',0)->count(),
        ];
    }

    public function leave_list(Request $request){
        $data = $this->paginateCompanyLeaves([1, 0], $request);
        return view('leave.leave',$data);
    }

    public function pending_list(Request $request){
        $data = $this->paginateCompanyLeaves([2], $request);
        return view('leave.pending_list',$data);
    }

    public function add(){
        $data = [];
        $data['user_list'] = [];
        if (session()->get('pmz_user_type') != 'user') {
            $companyId = session()->get('pmz_user_company_id') ?: session()->get('pmz_user_id');
            $data['user_list'] = User::select(['id', 'title', 'first_name', 'middle_name', 'last_name'])
                ->where('company_id', $companyId)
                ->where('status', 1)
                ->where('is_update', 1)
                ->where('is_verified', 1)
                ->orderBy('first_name', 'ASC')
                ->get();
        }
        return view('leave.add',$data);
    }

    public function save(Request $request){
        $isCompanyOrAdmin = session()->get('pmz_user_type') != 'user';
        $rules = [
            'from_date' => 'required',
            'to_date' => 'required',
            'leave_reason' => 'required',
        ];
        if ($isCompanyOrAdmin) {
            $rules['user_id'] = 'required';
        }
        $validatedData = $request->validate($rules);

        if ($request->from_date > $request->to_date) {
            toastr()->error('From date cannot be after To date.');
            return back()->withInput();
        }

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id') ?: ($isCompanyOrAdmin ? session()->get('pmz_user_id') : null);
            $saveData['user_id'] = $isCompanyOrAdmin ? $request->user_id : session()->get('pmz_user_id');
            $saveData['leave_type'] = $request->leave_type;
            $saveData['leave_hours'] = $request->leave_hours;
            $saveData['from_time'] = $request->from_time;
            $saveData['to_time'] = $request->to_time;
            $saveData['from_date'] = $request->from_date;
            $saveData['to_date'] = $request->to_date;
            $saveData['leave_reason'] = $request->leave_reason;

            User_leave::create($saveData);
            
            toastr()->success('Leave apply successfully.');
            return redirect()->route('leave');
        }else{
            toastr()->warning('Leave already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_leave::where('id',$request->id)->first();
        return view('leave.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'accept_comment' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_leave::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['from_date'] = $request->from_date;
            $saveData['to_date'] = $request->to_date;
            $saveData['leave_type'] = $request->leave_type;
            $saveData['leave_hours'] = $request->leave_hours;
            $saveData['from_time'] = $request->from_time;
            $saveData['to_time'] = $request->to_time;
            $saveData['leave_reason'] = $request->leave_reason;
            $saveData['accept_comment'] = $request->accept_comment;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Leave updated successfully.');
            return redirect()->route('leave.pending_list');
        }else{
            toastr()->warning('Leave already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_leave::where('id',$id)->delete();
        toastr()->success('Leave deleted successfully.');
        return redirect()->route('leave');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_leave::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Leave status change successfully.');
        return redirect()->route('leave');
    }
    
}
