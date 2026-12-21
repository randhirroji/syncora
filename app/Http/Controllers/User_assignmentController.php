<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Branch_role;

class Branch_rolesController extends Controller
{

    public function list(){
        $data = [];
        $data['list'] = Branch_role::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC')->get();
        return view('branch_role.list',$data);
    }

    public function add(){
        $data = [];
        return view('branch_role.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Branch_role::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Branch_role::create($saveData);
            toastr()->success('Branch role added successfully.');
            return redirect()->route('branch_role');
        }else{
            toastr()->warning('Branch role already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Branch_role::where('id',$request->id)->first();
        return view('branch_role.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Branch_role::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Branch role updated successfully.');
            return redirect()->route('branch_role');
        }else{
            toastr()->warning('Branch role already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Branch_role::where('id',$id)->delete();
        toastr()->success('Branch role deleted successfully.');
        return redirect()->route('branch_role');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Branch_role::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Branch role status change successfully.');
        return redirect()->route('branch_role');
    }
    
}
