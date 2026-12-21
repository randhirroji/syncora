<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Users_access;
use App\Models\Project;
use App\Models\User;

class User_accessController extends Controller
{

    public function list(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $query = Users_access::select(['users_accesses.*','users.title','users.first_name','users.middle_name','users.last_name'])
            ->leftJoin('users', 'users_accesses.user_id', '=', 'users.id')
            ->where('users_accesses.company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'users_accesses.status', $request);
        $search = $this->applyTableSearch($query, [
            'users.first_name',
            'users.middle_name',
            'users.last_name',
            'users_accesses.name',
            'users_accesses.date',
        ], $request);
        $data['list'] = $query->orderBy('users_accesses.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::select(['id','first_name','last_name'])->where('status',1)->where('company_id',$company_id)->orderBy('first_name','ASC')->get();
        $data['total_count'] = Users_access::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Users_access::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Users_access::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('user_access.list',$data);
    }

    public function add(){
    	$company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',$company_id)->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['project_list'] = Project::select(['id','project_name'])->where('status',1)->where('company_id',$company_id)->orderBy('project_name','ASC')->get();
        return view('user_access.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'user_id' => 'required',
                            'project_id' => 'required',
                            'name' => 'required'
                        ]);
        //$loginCheck = User_access::where('type_name',$request->type_name)->first();
        $input = $request->all();
        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_id'] = $request->user_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['name'] = $request->name;
            $saveData['date'] = $request->date;
            $saveData['access_link'] = $request->access_link;
            $saveData['access_user_id'] = $request->access_user_id;
            $saveData['access_password'] = $request->access_password;
            $saveData['assigned_by'] = $request->assigned_by;
            $saveData['access_details'] = $request->access_details;
            $saveData['status'] = $request->status;

            $role = Users_access::create($saveData);
            
            toastr()->success('User access added successfully.');
            return redirect()->route('user_access');
        }else{
            toastr()->warning('User access already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
    	$company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',$company_id)->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['project_list'] = Project::select(['id','project_name'])->where('status',1)->where('company_id',$company_id)->orderBy('project_name','ASC')->get();
        $data['details'] = Users_access::where('id',$request->id)->first();
        if($data['details']){
            $u = User::where('id', $data['details']->user_id)->first();
            if($u){
                $u_title = (strtolower($u->title) != "other" && $u->title) ? $u->title . ' ' : '';
                $data['details']->user_name = trim($u_title . $u->first_name . ' ' . $u->middle_name . ' ' . $u->last_name);
            }else{
                $data['details']->user_name = '';
            }

            $ab = User::where('id', $data['details']->assigned_by)->first();
            if($ab){
                $ab_title = (strtolower($ab->title) != "other" && $ab->title) ? $ab->title . ' ' : '';
                $data['details']->assigned_by_name = trim($ab_title . $ab->first_name . ' ' . $ab->middle_name . ' ' . $ab->last_name);
            }else{
                $data['details']->assigned_by_name = '';
            }

            $p = Project::where('id', $data['details']->project_id)->first();
            $data['details']->project_name = ($p) ? $p->project_name : '';
        }
        return view('user_access.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'user_id' => 'required',
                            'project_id' => 'required',
                            'name' => 'required'
                        ]);

        
        $loginCheck = Users_access::where('id',$request->id)->first();
        $input = $request->all();
        // dd($input);
        if ($loginCheck){

            $saveData = [];
            $saveData['user_id'] = $request->user_id;
            $saveData['project_id'] = $request->project_id;
            $saveData['name'] = $request->name;
            $saveData['date'] = $request->date;
            $saveData['access_link'] = $request->access_link;
            $saveData['access_user_id'] = $request->access_user_id;
            $saveData['access_password'] = $request->access_password;
            $saveData['assigned_by'] = $request->assigned_by;
            $saveData['access_details'] = $request->access_details;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('User access updated successfully.');
            return redirect()->route('user_access');
        }else{
            toastr()->warning('User access already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Users_access::where('id',$id)->delete();
        toastr()->success('User access deleted successfully.');
        return redirect()->route('user_access');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Users_access::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('User access status change successfully.');
        return redirect()->route('user_access');
    }
    
}
