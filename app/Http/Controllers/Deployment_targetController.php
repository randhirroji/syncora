<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Deployment_target;

class Deployment_targetController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['total_count'] = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Deployment_target::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('deployment_target.list',$data);
    }

    public function add(){
        $data = [];
        return view('deployment_target.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        //$loginCheck = Deployment_target::where('type_name',$request->type_name)->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $role = Deployment_target::create($saveData);
            
            toastr()->success('Deployment target added successfully.');
            return redirect()->route('deployment_target');
        }else{
            toastr()->warning('Deployment target already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Deployment_target::where('id',$request->id)->first();
        
        return view('deployment_target.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Deployment_target::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Deployment target updated successfully.');
            return redirect()->route('deployment_target');
        }else{
            toastr()->warning('Deployment target already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Deployment_target::where('id',$id)->delete();
        toastr()->success('Deployment target deleted successfully.');
        return redirect()->route('deployment_target');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Deployment_target::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Deployment target status change successfully.');
        return redirect()->route('deployment_target');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Deployment_target::create([
                'name'  => $data['NAME'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('deployment_target');
    }
    
}
