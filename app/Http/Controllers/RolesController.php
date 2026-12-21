<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Role;
use App\Models\Menu;
use App\Models\Sub_menu;
use App\Models\Role_access;
use App\Models\Role_common_access;

class RolesController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Role::where('company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, [
            'role_name',
        ], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Role::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Role::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Role::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('roles.list',$data);
    }

    public function add(){
        $data = [];
        $data['list'] = Role_common_access::where("status",1)->where("parent_id",1)->get();
        return view('roles.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Role::where('company_id',session()->get('pmz_user_company_id'))->where('role_name',$request->name)->first();

        $input = $request->all();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['role_name'] = $request->name;
            $saveData['status'] = $request->status;

            $role = Role::create($saveData);

            $list = Role_common_access::where("status",1)->where("parent_id", 1)->get();

            foreach($list as $val){
                $subData = [];
                $subData = [
                    'role_id' => $role->id,
                    'role_common_access_id' => $val->id,
                    'parent_id' => $val->parent_id,
                    'is_add' => isset($input['permission_add'][$val->id])?1:0,
                    'is_edit' => isset($input['permission_edit'][$val->id])?1:0,
                    'is_list' => isset($input['permission_list'][$val->id])?1:0,
                    'is_delete' => isset($input['permission_delete'][$val->id])?1:0,
                    'is_export' => isset($input['permission_export'][$val->id])?1:0,
                    'status' => 1
                ];
                Role_access::create($subData);
            }
            toastr()->success('Role added successfully.');
            return redirect()->route('roles');
        }else{
            toastr()->warning('Role already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Role::where('id',$request->id)->first();
        
        
        $data['list'] = Role_common_access::where("status",1)->where("parent_id",1)->get();


        $data['permissions'] = Role_access::where('role_id', $request->id)->get()->keyBy('role_common_access_id');

        // dd($data['permissions'][1]->is_list);
        return view('roles.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Role::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['role_name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            Role_access::where('role_id',$request->id)->delete();
            
            $list = Role_common_access::where("status",1)->where("parent_id", 1)->get();

            foreach($list as $val){
                $subData = [];
                $subData = [
                    'role_id' => $loginCheck->id,
                    'role_common_access_id' => $val->id,
                    'parent_id' => $val->parent_id,
                    'is_add' => isset($input['permission_add'][$val->id])?1:0,
                    'is_edit' => isset($input['permission_edit'][$val->id])?1:0,
                    'is_list' => isset($input['permission_list'][$val->id])?1:0,
                    'is_delete' => isset($input['permission_delete'][$val->id])?1:0,
                    'is_export' => isset($input['permission_export'][$val->id])?1:0,
                    'status' => 1
                ];
                Role_access::create($subData);
            }

            toastr()->success('Role updated successfully.');
            return redirect()->route('roles');
        }else{
            toastr()->warning('Role already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Role::where('id',$id)->delete();
        toastr()->success('Role deleted successfully.');
        return redirect()->route('roles');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Role::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Role status change successfully.');
        return redirect()->route('roles');
    }
    
}
