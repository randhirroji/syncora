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

use Carbon\Carbon;

class Company_time_sheetController extends Controller
{

    public function list(Request $request){
        $data = [];

        $data['search_user_id'] = $request->search_user_id;
        $search_type = $request->search_type;
        $data['user_list'] = User::where('users.company_id',session()->get('pmz_user_company_id'))
                ->where('users.is_update',1)->where('users.is_verified',1)->where('status',1)->get();
        $query = User_time_sheet::select(['user_time_sheets.*','projects.project_name','projects.project_icon','users.title as user_title','users.first_name','users.middle_name','users.last_name','products.name as product_name','projects.project_type'])
                ->leftJoin('projects', 'projects.id', '=', 'user_time_sheets.project_id')
                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                ->leftJoin('users', 'users.id', '=', 'user_time_sheets.user_id')
                ->where('user_time_sheets.company_id',session()->get('pmz_user_company_id'));

        if($data['search_user_id']){
            $query->where('user_time_sheets.user_id',$data['search_user_id']);
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('user_time_sheets.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('user_time_sheets.status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('user_time_sheets.created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_time_sheets.status', $request);
        $search = $this->applyTableSearch($query, ['user_time_sheets.title', 'projects.project_name', 'products.name', 'users.first_name', 'users.last_name'], $request);

        if($search_type == 2){
            $data['list'] = $query->orderBy('user_time_sheets.created_at','DESC')->get();
            $fileName = 'user_time_sheet.csv';

            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ["SN","User Name","Project","Title","Sheet Date","Time","Description ","Created Date","Status"]);
                foreach ($data['list'] as $key => $row) {
                    if(strtolower((string)$row->user_title) != "other"){
                        $name = $row->user_title.' '.$row->first_name.' '.$row->middle_name.' '.$row->last_name;
                    }else{
                        $name = $row->first_name.' '.$row->middle_name.' '.$row->last_name;
                    }
                    $name = trim(preg_replace('/\s+/', ' ', $name));
                    $projectName = ($row->project_type == "Product") ? $row->product_name : $row->project_name;
                    $time = $row->hours.' : '.$row->minutes;
                    $status = ($row->status == 1)?'Active':'Inactive';
                    fputcsv($file, [$key+1,$name,$projectName,$row->title,$row->sheet_date,$time,$row->description ,$row->created_at,$status]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        $data['list'] = $query->orderBy('user_time_sheets.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        
        return view('company_time_sheet.list',$data);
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
        
        return view('company_time_sheet.add',$data);
    }

    public function save(Request $request){
        if (1){
            $saveData = [];
            $saveData['user_id'] = $request->user_id;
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
            return redirect()->route('company_time_sheet');
        }else{
            toastr()->warning('Time sheet already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_time_sheet::where('id',$request->id)->first();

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
        
        return view('company_time_sheet.edit',$data);
    }

    public function update(Request $request){

        $loginCheck = User_time_sheet::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['user_id'] = $request->user_id;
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
            return redirect()->route('company_time_sheet');
        }else{
            toastr()->warning('Time sheet already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_time_sheet::where('id',$id)->delete();
        toastr()->success('Time sheet deleted successfully.');
        return redirect()->route('company_time_sheet');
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
        return redirect()->route('company_time_sheet');
    }

    public function is_approved(Request $request){
        $id = $request->id;

        $loginCheck = User_time_sheet::where('id',$request->id)->first();

        if($loginCheck){
            $insertData = [];
            if($loginCheck->is_approved){
                $insertData['is_approved'] = 0;
            }else{
                $insertData['is_approved'] = 1;
            }

            $insertData['approved_date'] = Carbon::now();

            if(session()->get('pmz_user_type') == 'user'){
                $insertData['approved_by'] = session()->get('pmz_user_id');
            }else{
                $insertData['approved_by'] = null;
            }

            $loginCheck->update($insertData);
        }

        toastr()->success('Time sheet status change successfully.');
        return redirect()->route('company_time_sheet');
    }

    public function bulk_approved(Request $request){
        $ids = explode(',', $request->ids);

        $insertData = [];
        $insertData['approved_date'] = Carbon::now();
        $insertData['is_approved'] = 1;

        if(session()->get('pmz_user_type') == 'user'){
            $insertData['approved_by'] = session()->get('pmz_user_id');
        }else{
            $insertData['approved_by'] = null;
        }
        User_time_sheet::whereIn('id', $ids)->update($insertData);
        
        toastr()->success('Time sheet marked as approved.');
        return redirect()->route('company_time_sheet');
    }

    public function module(Request $request){
        $project_id = $request->project_id;
        $data = [];
        $data['result'] = Project_module::where('project_id',$project_id)->get();
        echo json_encode($data);
    }
    
}
