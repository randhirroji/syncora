<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_role;

class Branch_rolesController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Company_role::where('company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Company_role::count();
        $data['active_count'] = Company_role::where('status',1)->count();
        $data['recently_added'] = Company_role::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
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
        $loginCheck = Company_role::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Company_role::create($saveData);
            toastr()->success('Branch role added successfully.');
            return redirect()->route('branch_role');
        }else{
            toastr()->warning('Branch role already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Company_role::where('id',$request->id)->first();
        return view('branch_role.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Company_role::where('id',$request->id)->first();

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
        Company_role::where('id',$id)->delete();
        toastr()->success('Branch role deleted successfully.');
        return redirect()->route('branch_role');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Company_role::where('id',$request->id)->first();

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

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Branch_role::create([
                'name'  => $data['NAME'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('branch_role');
    }
    
}
