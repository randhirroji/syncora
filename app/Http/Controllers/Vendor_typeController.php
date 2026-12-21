<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Vendor_type;

class Vendor_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Vendor_type::where('company_id',session()->get('pmz_user_company_id'));
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['type_name', 'type_description'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('vendor_type.list',$data);
    }

    public function add(){
        $data = [];
        return view('vendor_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'type_name' => 'required'
                        ]);
        $loginCheck = Vendor_type::where('company_id',session()->get('pmz_user_company_id'))->where('type_name',$request->type_name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['type_name'] = $request->type_name;
            $saveData['type_description'] = $request->type_description;
            $saveData['status'] = $request->status;

            $role = Vendor_type::create($saveData);
            
            toastr()->success('Vendor type added successfully.');
            return redirect()->route('vendor_type');
        }else{
            toastr()->warning('Vendor type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Vendor_type::where('id',$request->id)->first();
        
        return view('vendor_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'type_name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Vendor_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['type_name'] = $request->type_name;
            $saveData['type_description'] = $request->type_description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Vendor type updated successfully.');
            return redirect()->route('vendor_type');
        }else{
            toastr()->warning('Vendor type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Vendor_type::where('id',$id)->delete();
        toastr()->success('Vendor type deleted successfully.');
        return redirect()->route('vendor_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Vendor_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Vendor type status change successfully.');
        return redirect()->route('vendor_type');
    }
    
}
