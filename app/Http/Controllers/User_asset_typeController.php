<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_asset_type;

class User_asset_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = User_asset_type::where('company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('user_asset_type.list',$data);
    }

    public function add(){
        $data = [];
        return view('user_asset_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = User_asset_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            User_asset_type::create($saveData);
            toastr()->success('Asset type added successfully.');
            return redirect()->route('asset_type');
        }else{
            toastr()->warning('Asset type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_asset_type::where('id',$request->id)->first();
        return view('user_asset_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_asset_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Asset type updated successfully.');
            return redirect()->route('asset_type');
        }else{
            toastr()->warning('Asset type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_asset_type::where('id',$id)->delete();
        toastr()->success('Asset type deleted successfully.');
        return redirect()->route('asset_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_asset_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Asset type status change successfully.');
        return redirect()->route('asset_type');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            User_asset_type::create([
                'name'  => $data['NAME'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('asset_type');
    }
    
}
