<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_time_sheet;
use App\Models\Project_user;
use App\Models\Project_module;
use App\Models\Time_sheet_type;
use App\Models\User;
use App\Models\Training_user;
use App\Models\Rnd_user;
use App\Models\Activity_user;
use App\Models\Project_version;
use App\Models\Project_rnd_user;
use App\Models\Project_issue;
use App\Models\Project_change_request;

class User_time_sheetController extends Controller
{

    public function list(Request $request){
        $data = [];

        $query = User_time_sheet::select(['user_time_sheets.*','projects.project_name','projects.project_icon','users.title as user_title','users.first_name','users.middle_name','users.last_name','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'user_time_sheets.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->leftJoin('users', 'users.id', '=', 'user_time_sheets.approved_by')
                                ->where('user_time_sheets.user_id',session()->get('pmz_user_id'));

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('user_time_sheets.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('user_time_sheets.status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('user_time_sheets.created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_time_sheets.status', $request);
        $search = $this->applyTableSearch($query, ['user_time_sheets.title', 'projects.project_name', 'products.name', 'users.first_name', 'users.last_name'], $request);

        $data['list'] = $query->orderBy('user_time_sheets.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        
        return view('user_time_sheet.list',$data);
    }

    

    public function add(){
        $data = [];
        $data['project_list'] = Project_user::select(['projects.id','projects.project_name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                ->where('projects.project_type','Project')
                                ->where('project_users.user_id',session()->get('pmz_user_id'))
                                ->orderBy('id','DESC')->get();
        $data['product_list'] = Project_user::select(['projects.id','projects.project_name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                ->where('projects.project_type','Product')
                                ->where('project_users.user_id',session()->get('pmz_user_id'))
                                ->orderBy('id','DESC')->get();

        $data['training_list'] = Training_user::select(['trainings.id','trainings.title'])
                            ->leftJoin('trainings','trainings.id', '=', 'training_users.training_id')
                            ->where('training_users.user_id',session()->get('pmz_user_id'))
                            ->orderBy('trainings.created_at','DESC')->get();

        $data['rnd_list'] = Rnd_user::select(['rnds.id','rnds.title'])
                            ->leftJoin('rnds','rnds.id', '=', 'rnd_users.rnd_id')
                            ->where('rnd_users.user_id',session()->get('pmz_user_id'))
                            ->where('rnds.company_id',session()->get('pmz_user_company_id'))
                            ->orderBy('rnds.created_at','DESC')->get();

        $data['activity_list'] = Activity_user::select(['activities.id','activities.title'])
                            ->leftJoin('activities','activities.id', '=', 'activity_users.activity_id')
                            ->where('activity_users.user_id',session()->get('pmz_user_id'))
                            ->orderBy('activity_users.created_at','DESC')->get();
                            
        $data['time_sheet_type_list'] = Time_sheet_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::where('users.company_id',session()->get('pmz_user_company_id'))
                ->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        
        return view('user_time_sheet.add',$data);
    }

    public function save(Request $request){
        $validatedData = Validator::make($request->all(), [
            'sheet_date' => 'required|date',
            'title' => 'required',
        ]);

        if ($validatedData->fails()) {
            return back()->withErrors($validatedData)->withInput();
        }

        // Future date check (TC-TS-004)
        if ($request->sheet_date > date('Y-m-d')) {
            toastr()->error('Timesheet cannot be logged for future dates.');
            return back()->withInput();
        }

        $hours = (float)($request->hours ?? 0);
        $minutes = (float)($request->minutes ?? 0);

        // Negative boundary check (TC-TS-003)
        if ($hours < 0 || $minutes < 0 || ($hours == 0 && $minutes == 0)) {
            toastr()->error('Hours must be greater than zero.');
            return back()->withInput();
        }

        // 24-hour daily boundary check (TC-TS-002)
        $entryTotal = $hours + ($minutes / 60);
        if ($entryTotal > 24) {
            toastr()->error('Daily logged time cannot exceed 24 hours.');
            return back()->withInput();
        }

        $existingSheets = User_time_sheet::where('user_id', session()->get('pmz_user_id'))
            ->where('sheet_date', $request->sheet_date)
            ->get();
        $totalDayHours = 0;
        foreach ($existingSheets as $sheet) {
            $totalDayHours += (float)$sheet->hours + ((float)$sheet->minutes / 60);
        }
        if (($totalDayHours + $entryTotal) > 24) {
            toastr()->error('Daily logged time cannot exceed 24 hours (already logged: ' . round($totalDayHours, 1) . ' hrs).');
            return back()->withInput();
        }

        if (1){
            $saveData = [];
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['branch_id'] = session()->get('pmz_user_branch_id');
            $saveData['user_id'] = session()->get('pmz_user_id');
            if($request->project_id){
                $saveData['project_id'] = $request->project_id;
            }else{
                $saveData['project_id'] = $request->product_id;
            }
            
            $saveData['time_sheet_type_id'] = $request->time_sheet_type_id;
            $saveData['work_type_id'] = $request->work_type_id;
            $saveData['project_version_id'] = $request->project_version_id;
            $saveData['project_module_id'] = $request->project_module_id;
            $saveData['project_rnd_id'] = $request->project_rnd_id;
            $saveData['project_developent_id'] = $request->project_developent_id;
            $saveData['project_issue_id'] = $request->project_issue_id;
            $saveData['project_change_request_id'] = $request->project_change_request_id;
            $saveData['training_id'] = $request->training_id;
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['activity_id'] = $request->activity_id;
            $saveData['sheet_date'] = $request->sheet_date;
            $saveData['hours'] = $request->hours;
            $saveData['minutes'] = $request->minutes;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            // dd($saveData);

            $role = User_time_sheet::create($saveData);
            
            toastr()->success('Time sheet added successfully.');
            return redirect()->route('user_time_sheet');
        }else{
            toastr()->warning('Time sheet already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_time_sheet::where('id',$request->id)->first();
        if(!$data['details']){
            toastr()->error('Timesheet not found.');
            return redirect()->route('user_time_sheet');
        }
        if($data['details']->is_approved == 1){
            toastr()->warning('Approved timesheet cannot be edited.');
            return redirect()->route('user_time_sheet');
        }

        $data['project_list'] = Project_user::select(['projects.id','projects.project_name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                ->where('projects.project_type','Project')
                                ->where('project_users.user_id',session()->get('pmz_user_id'))
                                ->orderBy('id','DESC')->get();
        $data['product_list'] = Project_user::select(['projects.id','projects.project_name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('projects', 'projects.id', '=', 'project_users.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('projects.company_id',session()->get('pmz_user_company_id'))
                                ->where('projects.project_type','Product')
                                ->where('project_users.user_id',session()->get('pmz_user_id'))
                                ->orderBy('id','DESC')->get();

        $data['training_list'] = Training_user::select(['trainings.id','trainings.title'])
                            ->leftJoin('trainings','trainings.id', '=', 'training_users.training_id')
                            ->where('training_users.user_id',session()->get('pmz_user_id'))
                            ->orderBy('trainings.created_at','DESC')->get();

        $data['rnd_list'] = Rnd_user::select(['rnds.id','rnds.title'])
                            ->leftJoin('rnds','rnds.id', '=', 'rnd_users.rnd_id')
                            ->where('rnd_users.user_id',session()->get('pmz_user_id'))
                            ->where('rnds.company_id',session()->get('pmz_user_company_id'))
                            ->orderBy('rnds.created_at','DESC')->get();

        $data['activity_list'] = Activity_user::select(['activities.id','activities.title'])
                            ->leftJoin('activities','activities.id', '=', 'activity_users.activity_id')
                            ->where('activity_users.user_id',session()->get('pmz_user_id'))
                            ->orderBy('activity_users.created_at','DESC')->get();

        $data['version_list'] = Project_version::where('project_id',$data['details']->project_id)->where('status',1)->get();;
        $data['modules_list'] = Project_module::where('version_id',$data['details']->version_id)->where('project_id',$data['details']->project_id)->where('status',1)->get();
        $data['project_rnd_list'] = Project_rnd_user::select(['project_rnds.*','project_rnd_users.id as project_rnd_user_id'])->leftJoin('project_rnds', 'project_rnd_users.project_rnd_id', '=', 'project_rnds.id')->where('project_rnds.project_id',$data['details']->project_id)->where('project_rnds.version_id',$data['details']->version_id)->where('project_rnds.module_id',$data['details']->module_id)->get();;
        $data['project_issue_list'] = Project_issue::select(['project_issues.*'])->where('project_issues.project_id',$data['details']->project_id)->where('project_issues.version_id',$data['details']->version_id)->where('project_issues.modules_id',$data['details']->module_id)->get();
        $data['project_change_request_list'] = Project_change_request::select(['project_change_requests.*'])->where('project_change_requests.project_id',$data['details']->project_id)->where('project_change_requests.version_id',$data['details']->version_id)->where('project_change_requests.modules_id',$data['details']->module_id)->get();;
        $data['developent_list'] = [];

        $data['time_sheet_type_list'] = Time_sheet_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::where('users.company_id',session()->get('pmz_user_company_id'))
                ->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        
        return view('user_time_sheet.edit',$data);
    }

    public function update(Request $request){

        $loginCheck = User_time_sheet::where('id',$request->id)->first();

        if ($loginCheck){
            if($loginCheck->is_approved == 1){
                toastr()->error('Approved timesheet cannot be modified.');
                return redirect()->route('user_time_sheet');
            }

            if ($request->sheet_date && $request->sheet_date > date('Y-m-d')) {
                toastr()->error('Timesheet cannot be logged for future dates.');
                return back()->withInput();
            }

            $hours = (float)($request->hours ?? 0);
            $minutes = (float)($request->minutes ?? 0);
            if ($hours < 0 || $minutes < 0 || ($hours == 0 && $minutes == 0)) {
                toastr()->error('Hours must be greater than zero.');
                return back()->withInput();
            }

            $entryTotal = $hours + ($minutes / 60);
            if ($entryTotal > 24) {
                toastr()->error('Daily logged time cannot exceed 24 hours.');
                return back()->withInput();
            }

            $existingSheets = User_time_sheet::where('user_id', session()->get('pmz_user_id'))
                ->where('sheet_date', $request->sheet_date)
                ->where('id', '!=', $request->id)
                ->get();
            $totalDayHours = 0;
            foreach ($existingSheets as $sheet) {
                $totalDayHours += (float)$sheet->hours + ((float)$sheet->minutes / 60);
            }
            if (($totalDayHours + $entryTotal) > 24) {
                toastr()->error('Daily logged time cannot exceed 24 hours (already logged: ' . round($totalDayHours, 1) . ' hrs).');
                return back()->withInput();
            }

            $saveData = [];
            if($request->project_id){
                $saveData['project_id'] = $request->project_id;
            }else{
                $saveData['project_id'] = $request->product_id;
            }
            
            $saveData['time_sheet_type_id'] = $request->time_sheet_type_id;
            $saveData['work_type_id'] = $request->work_type_id;
            $saveData['project_version_id'] = $request->project_version_id;
            $saveData['project_module_id'] = $request->project_module_id;
            $saveData['project_rnd_id'] = $request->project_rnd_id;
            $saveData['project_developent_id'] = $request->project_developent_id;
            $saveData['project_issue_id'] = $request->project_issue_id;
            $saveData['project_change_request_id'] = $request->project_change_request_id;
            $saveData['training_id'] = $request->training_id;
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['activity_id'] = $request->activity_id;
            $saveData['sheet_date'] = $request->sheet_date;
            $saveData['hours'] = $request->hours;
            $saveData['minutes'] = $request->minutes;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Time sheet updated successfully.');
            return redirect()->route('user_time_sheet');
        }else{
            toastr()->warning('Time sheet already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        $sheet = User_time_sheet::where('id',$id)->first();
        if ($sheet) {
            if ($sheet->is_approved == 1) {
                toastr()->error('Approved timesheet cannot be deleted.');
                return redirect()->route('user_time_sheet');
            }
            $sheet->delete();
            toastr()->success('Time sheet deleted successfully.');
        } else {
            toastr()->error('Time sheet not found.');
        }
        return redirect()->route('user_time_sheet');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_time_sheet::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Time sheet status change successfully.');
        return redirect()->route('user_time_sheet');
    }

    public function module(Request $request){
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_module::where('project_id',$project_id)->get();
        echo json_encode($data);
    }
    
}
