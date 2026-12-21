<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Module;

class ModulesController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Module::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['total_hours'] = (clone $query)->sum('total_hours');

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['module_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('modules.list',$data);
    }

    public function add(){
        $data = [];
        return view('modules.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'module_name' => 'required'
                        ]);
        //$loginCheck = Module::where('type_name',$request->type_name)->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['module_name'] = $request->module_name;
            $saveData['total_hours'] = $request->total_hours;
            $saveData['status'] = $request->status;

            $role = Module::create($saveData);
            
            toastr()->success('Module added successfully.');
            return redirect()->route('modules');
        }else{
            toastr()->warning('Module already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Module::where('id',$request->id)->first();
        
        return view('modules.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'module_name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Module::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['module_name'] = $request->module_name;
            $saveData['total_hours'] = $request->total_hours;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Module updated successfully.');
            return redirect()->route('modules');
        }else{
            toastr()->warning('Module already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Module::where('id',$id)->delete();
        toastr()->success('Module deleted successfully.');
        return redirect()->route('modules');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Module::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Module status change successfully.');
        return redirect()->route('modules');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Module::create([
                'module_name'  => $data['NAME'],
                'total_hours'  => $data['TOTAL HOURS'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('modules');
    }
    
}
