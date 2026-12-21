<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_role;
use App\Models\Project;
use App\Models\User_access;
use App\Models\User;
use App\Models\Role_category;
use App\Models\User_role_access;
use App\Models\User_role_assignment;
use App\Models\User_role_user_role_type;
use App\Models\User_role_responsibility;
use App\Models\Role_responsibility;

class User_roleController extends Controller
{

    public function list(Request $request){
        $company_id = session()->get('pmz_user_company_id');
        $data = [];
        $query = User_role::where('company_id',$company_id);
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, [
            'name',
            'description',
        ], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::select(['id','first_name','last_name'])->where('status',1)->where('company_id',$company_id)->orderBy('first_name','ASC')->get();
        $data['total_count'] = User_role::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = User_role::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = User_role::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('user_role.list',$data);
    }

    public function add(){
    	$company_id = session()->get('pmz_user_company_id');
        $data = [];
        $data['user_role_type_list'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        $data['list'] = User_access::where("status",1)->where("parent_id",0)->orderBy('order', 'ASC')->get();
        foreach ($data['list'] as $key => $value) {
            $data['list'][$key]->list = User_access::where("status",1)->where("parent_id",$value->id)->orderBy('order', 'asc')->get();
        }
        return view('user_role.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = User_role::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();
        $input = $request->all();
        // dd($input);
        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;

            $res = User_role::create($saveData);

            if ($res){
                foreach($request->user_role_type_id as $key=>$val){
                    $parentData = [
                        'user_role_id' => $res->id,
                        'user_role_type_id' => $val,
                        'status' => 1
                    ];
                    User_role_user_role_type::create($parentData);
                }
                foreach($request->responsibilities_id as $key=>$val){
                    $parentData = [
                        'user_role_id' => $res->id,
                        'user_role_detail_id' => $val,
                        'status' => 1
                    ];
                    User_role_responsibility::create($parentData);
                }

                $list = User_access::where("status",1)->where("parent_id", '!=', 0)->get();

                foreach($list as $val){
                    $subData = [];
                    $subData = [
                        'user_role_id' => $res->id,
                        'user_access_id' => $val->id,
                        'parent_id' => $val->parent_id,
                        'is_add' => isset($input['permission_add'][$val->id])?1:0,
                        'is_edit' => isset($input['permission_edit'][$val->id])?1:0,
                        'is_list' => isset($input['permission_list'][$val->id])?1:0,
                        'is_delete' => isset($input['permission_delete'][$val->id])?1:0,
                        'is_export' => isset($input['permission_export'][$val->id])?1:0,
                        'status' => 1
                    ];
                    User_role_access::create($subData);
                }
            }
            
            toastr()->success('User role added successfully.');
            return redirect()->route('user_role.details', ['user_role_id' => $res->id]);
        }else{
            toastr()->warning('User role already exist');
            return back()->withInput();
        }
    }

    public function details(Request $request){
        $user_role_id = $request->user_role_id;
        $data =[];
        $data['user_role'] = User_role::where('id',$user_role_id)->first();

        $data['user_role_user_role_type'] = User_role_user_role_type::select(['user_role_user_role_types.*','role_categories.name as user_role_type_name'])
                            ->leftJoin('role_categories', 'role_categories.id', '=', 'user_role_user_role_types.user_role_type_id')
                            ->where('user_role_id',$user_role_id)
                            ->orderBy('role_categories.id','ASC')->get();

        foreach($data['user_role_user_role_type'] as $key =>$value){
            $data['user_role_user_role_type'][$key]->responsibility = User_role_responsibility::select(['role_responsibilities.id','role_responsibilities.name','role_responsibilities.description'])
                            ->leftJoin('role_responsibilities', 'role_responsibilities.id', '=', 'user_role_responsibilities.user_role_detail_id')
                            ->where('user_role_id',$user_role_id)
                            ->where('role_responsibilities.user_role_type_id',$value->user_role_type_id)
                            ->get();
        }

        // dd($data['user_role_user_role_type']);
        return view('user_role.details',$data);
    }

    public function edit(Request $request){
    	$company_id = session()->get('pmz_user_company_id');
        $data = [];

        $data['role'] = User_role::findOrFail($request->id);
        $data['list'] = User_access::where("status", 1)->where("parent_id", 0)->orderBy('order', 'asc')->get();

        foreach ($data['list'] as $key => $value) {
            $data['list'][$key]->list = User_access::where("status", 1)->where("parent_id", $value->id)->orderBy('order', 'asc')->get();
        }

        $data['permissions'] = User_role_access::where('user_role_id', $request->id)->get()->keyBy('user_access_id');
        $data['user_role_type_list'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $user_role_type_ids = [];
        foreach($data['user_role_type_list'] as $key => $value){
            $user_role_user_role_type = User_role_user_role_type::where("user_role_id", $request->id)->where("user_role_type_id", $value->id)->first();
            if($user_role_user_role_type){
                array_push($user_role_type_ids,$value->id);
                $data['user_role_type_list'][$key]->selected = "selected";
            }else{
                $data['user_role_type_list'][$key]->selected = "";
            }

            
        }
        $data['user_role_detail_list'] = Role_responsibility::where('company_id',session()->get('pmz_user_company_id'))->whereIn('user_role_type_id',$user_role_type_ids)->where('status',1)->get();

        $data['user_role_user_role_type_list'] = User_role_responsibility::select(['user_role_responsibilities.*', 'role_responsibilities.name as user_role_detail_name'])
                    ->leftJoin('role_responsibilities', 'role_responsibilities.id', '=', 'user_role_responsibilities.user_role_detail_id')
                    ->where('user_role_responsibilities.user_role_id', $request->id)
                    ->get();

        // foreach($data['user_role_detail_list'] as $key => $value){
        //     $user_role_user_role_type = User_role_responsibility::where("user_role_id", $request->id)->where("user_role_detail_id", $value->id)->first();
        //     if($user_role_user_role_type){
        //         $data['user_role_detail_list'][$key]->selected = "selected";
        //     }else{
        //         $data['user_role_detail_list'][$key]->selected = "";
        //     }
        // }
        // dd($data['permissions']);
        return view('user_role.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
            'name' => 'required'
        ]);

        $input = $request->all();

        $role = User_role::findOrFail($request->id);

        $role->update([
            'name' => $request->name ?? '',
            'description' => $request->description ?? ''
        ]);

        User_role_user_role_type::where('user_role_id', $request->id)->delete();

        foreach($request->user_role_type_id as $key=>$val){
            $parentData = [
                'user_role_id' => $request->id,
                'user_role_type_id' => $val,
                'status' => 1
            ];
            User_role_user_role_type::create($parentData);
        }

        User_role_responsibility::where('user_role_id', $request->id)->delete();

        foreach($request->responsibilities_id as $key=>$val){
            $parentData = [
                'user_role_id' => $request->id,
                'user_role_detail_id' => $val,
                'status' => 1
            ];
            User_role_responsibility::create($parentData);
        }

        User_role_access::where('user_role_id', $request->id)->delete();

        // dd($input);
        // if (!empty($request->permission)) {
        //     foreach ($request->permission as $val) {

        //     }
        // }

        $list = User_access::where("status", 1)->where("parent_id", '!=', 0)->get();

        // dd($input);
        foreach ($list as $val) {
            User_role_access::create([
                'user_role_id' => $request->id,
                'user_access_id' => $val->id,
                'parent_id' => $val->parent_id,
                'is_add' => isset($input['permission_add'][$val->id]) ? 1 : 0,
                'is_edit' => isset($input['permission_edit'][$val->id]) ? 1 : 0,
                'is_list' => isset($input['permission_list'][$val->id]) ? 1 : 0,
                'is_delete' => isset($input['permission_delete'][$val->id]) ? 1 : 0,
                'is_export' => isset($input['permission_export'][$val->id]) ? 1 : 0,
                'status' => 1
            ]);
        }

        toastr()->success('User role updated successfully.');
        return redirect()->route('user_role.details', ['user_role_id' => $request->id]);
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_role::where('id',$id)->delete();
        toastr()->success('User role deleted successfully.');
        return redirect()->route('user_role');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_role::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('User role status change successfully.');
        return redirect()->route('user_role');
    }

    public function view(Request $request){
        $id = $request->id;
        $data = [];
        $data['list'] = User_role_assignment::select(['user_role_details.*','user_role_types.name as user_role_type_name'])
                            ->leftJoin('user_role_types', 'user_role_types.id', '=', 'user_role_details.user_role_type_id')
                            ->where('user_role_id',$id)->get();
        return view('user_role.view',$data);
    }
    
}
