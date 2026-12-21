<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Estimation_type;

class Estimation_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Estimation_type::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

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
        return view('estimation_type.list',$data);
    }

    public function add(){
        $data = [];
        return view('estimation_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Estimation_type::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Estimation_type::create($saveData);
        
            toastr()->success('Estimation type added successfully.');
            return redirect()->route('estimation_type');
        }else{
            toastr()->warning('Estimation type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Estimation_type::where('id',$request->id)->first();
        return view('estimation_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Estimation_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Estimation type updated successfully.');
            return redirect()->route('estimation_type');
        }else{
            toastr()->warning('Estimation type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Estimation_type::where('id',$id)->delete();
        toastr()->success('Estimation type deleted successfully.');
        return redirect()->route('estimation_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Estimation_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Estimation type status change successfully.');
        return redirect()->route('estimation_type');
    }
}
