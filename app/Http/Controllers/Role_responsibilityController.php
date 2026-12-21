<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Role_responsibility;
use App\Models\User_role;
use App\Models\Role_category;
use App\Models\Role_metric;

class Role_responsibilityController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Role_responsibility::select(['role_responsibilities.*','role_categories.name as user_role_type_name'])
                            ->leftJoin('role_categories', 'role_categories.id', '=', 'role_responsibilities.user_role_type_id')
                            ->where('role_responsibilities.company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'role_responsibilities.status', $request);
        $search = $this->applyTableSearch($query, [
            'role_responsibilities.name',
            'role_responsibilities.description',
            'role_categories.name',
        ], $request);
        $data['list'] = $query->orderBy('role_responsibilities.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Role_responsibility::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Role_responsibility::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Role_responsibility::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('role_responsibility.list',$data);
    }

    public function add(){
        $data = [];
        $data['user_role_list'] = User_role::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_role_type_list'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('role_responsibility.add',$data);
    }

    public function save(Request $request){

        // $input = $request->all();
        // dd($input);

        $validatedData = $request->validate([
                            'user_role_type_id' => 'required'
                        ]);
        // $loginCheck = Role_responsibility::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['user_role_type_id'] = $request->user_role_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $role_responsibility = Role_responsibility::create($saveData);

            $insertData = [];
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            $insertData['role_responsibility_id'] = $role_responsibility->id;

            foreach($request->responsibilities_id as $value){
                $insertData['name'] = $value;
                Role_metric::create($insertData);
            }

            toastr()->success('Responsibility added successfully.');
            return redirect()->route('role_responsibility');
        }else{
            toastr()->warning('Responsibility already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Role_responsibility::where('id',$request->id)->first();
        if($data['details']){
            $uc = Role_category::where('id', $data['details']->user_role_type_id)->first();
            $data['details']->user_role_type_name = ($uc) ? $uc->name : '';
        }
        $data['user_role_list'] = User_role::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['role_metric_list'] = Role_metric::where('role_responsibility_id',$request->id)->where('status',1)->get();
        $data['user_role_type_list'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('role_responsibility.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'user_role_type_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Role_responsibility::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['user_role_type_id'] = $request->user_role_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            Role_metric::where('role_responsibility_id',$request->id)->delete();
            
            $insertData = [];
            $insertData['company_id'] = session()->get('pmz_user_company_id');
            $insertData['role_responsibility_id'] = $request->id;

            foreach($request->responsibilities_id as $value){
                $insertData['name'] = $value;
                Role_metric::create($insertData);
            }

            toastr()->success('Responsibility updated successfully.');
            return redirect()->route('role_responsibility');
        }else{
            toastr()->warning('Responsibility already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Role_responsibility::where('id',$id)->delete();
        toastr()->success('Responsibility deleted successfully.');
        return redirect()->route('role_responsibility');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Role_responsibility::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Responsibility status change successfully.');
        return redirect()->route('role_responsibility');
    }
    
}
