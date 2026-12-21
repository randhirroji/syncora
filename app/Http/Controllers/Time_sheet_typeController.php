<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Time_sheet_type;

class Time_sheet_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Time_sheet_type::where('company_id',session()->get('pmz_user_company_id'));

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status',1)->count();
        $data['inactive_count'] = (clone $query)->where('status',0)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at','>=',now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);

        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('time_sheet_type.list',$data);
    }

    public function add(){
        $data = [];
        return view('time_sheet_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Time_sheet_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Time_sheet_type::create($saveData);
            toastr()->success('Time Sheet Type added successfully.');
            return redirect()->route('time_sheet_type');
        }else{
            toastr()->warning('Time Sheet Type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Time_sheet_type::where('id',$request->id)->first();
        return view('time_sheet_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Time_sheet_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Time Sheet Type updated successfully.');
            return redirect()->route('time_sheet_type');
        }else{
            toastr()->warning('Time Sheet Type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Time_sheet_type::where('id',$id)->delete();
        toastr()->success('Time Sheet Type deleted successfully.');
        return redirect()->route('time_sheet_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Time_sheet_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Time Sheet Type status change successfully.');
        return redirect()->route('time_sheet_type');
    }
    
}
