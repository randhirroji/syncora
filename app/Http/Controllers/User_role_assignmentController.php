<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User;
use App\Models\User_role_assignment;
use App\Models\User_role_detail;

class User_role_assignmentController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = User_role_assignment::select(['user_role_assignments.*','users.title','users.first_name','users.middle_name','users.last_name','user_role_types.name as user_role_type_name'])
                        ->leftJoin('users', 'users.id', '=', 'user_role_assignments.user_id')
                        ->leftJoin('user_role_details', 'user_role_details.id', '=', 'user_role_assignments.user_role_type_id')
                        ->leftJoin('user_role_types', 'user_role_types.id', '=', 'user_role_details.user_role_type_id')
                        ->where('user_role_assignments.company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'users.first_name',
            'users.middle_name',
            'users.last_name',
            'user_role_types.name',
            'user_role_assignments.percentage',
        ], $request);
        $data['list'] = $query->orderBy('user_role_assignments.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        return view('user_role_assignment.list',$data);
    }

    public function add(){
        $data = [];
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();


        return view('user_role_assignment.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'user_id' => 'required'
                        ]);

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_id'] = $request->user_id;
            $saveData['user_role_type_id'] = $request->user_role_type_id;
            $saveData['percentage'] = $request->percentage;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            User_role_assignment::create($saveData);
            toastr()->success('User role assignment added successfully.');
            return redirect()->route('user_role_assignment');
        }else{
            toastr()->warning('User role assignment already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_role_assignment::where('id',$request->id)->first();
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();

        $data['user_role_type_list'] = User_role_detail::select(['user_role_details.*','user_role_types.name as name'])
                                ->leftJoin('user_role_types', 'user_role_types.id', '=', 'user_role_details.user_role_type_id')
                                ->where('user_role_details.id',$data['details']->user_role_type_id)->get();

        return view('user_role_assignment.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'user_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_role_assignment::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['user_id'] = $request->user_id;
            $saveData['user_role_type_id'] = $request->user_role_type_id;
            $saveData['percentage'] = $request->percentage;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);

            toastr()->success('User role assignment updated successfully.');
            return redirect()->route('user_role_assignment');
        }else{
            toastr()->warning('User role assignment already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_role_assignment::where('id',$id)->delete();
        toastr()->success('User role assignment deleted successfully.');
        return redirect()->route('user_role_assignment');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_role_assignment::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('User role assignment status change successfully.');
        return redirect()->route('user_role_assignment');
    }
    
}
