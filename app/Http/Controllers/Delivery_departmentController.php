<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Delivery_department;

class Delivery_departmentController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Delivery_department::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('delivery_department.list',$data);
    }

    public function add(){
        $data = [];
        return view('delivery_department.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Delivery_department::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $role = Delivery_department::create($saveData);
            
            toastr()->success('Delivery department added successfully.');
            return redirect()->route('delivery_department');
        }else{
            toastr()->warning('Delivery department already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Delivery_department::where('id',$request->id)->first();
        
        return view('delivery_department.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Delivery_department::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Delivery department updated successfully.');
            return redirect()->route('delivery_department');
        }else{
            toastr()->warning('Delivery department already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Delivery_department::where('id',$id)->delete();
        toastr()->success('Delivery department deleted successfully.');
        return redirect()->route('delivery_department');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Delivery_department::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Delivery department status change successfully.');
        return redirect()->route('delivery_department');
    }
    
}
