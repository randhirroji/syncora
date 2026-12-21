<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Role_category;

class Role_categoryController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Role_category::where('company_id',session()->get('pmz_user_company_id'));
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
        $data['total_count'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Role_category::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('role_category.list',$data);
    }

    public function add(){
        $data = [];
        return view('role_category.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Role_category::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Role_category::create($saveData);
            toastr()->success('Role category added successfully.');
            return redirect()->route('role_category');
        }else{
            toastr()->warning('Role category already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Role_category::where('id',$request->id)->first();
        return view('role_category.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Role_category::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Role category updated successfully.');
            return redirect()->route('role_category');
        }else{
            toastr()->warning('Role category already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Role_category::where('id',$id)->delete();
        toastr()->success('Role category deleted successfully.');
        return redirect()->route('role_category');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Role_category::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Role category status change successfully.');
        return redirect()->route('role_category');
    }
    
}
