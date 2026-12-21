<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Work_sector;

class Work_sectorController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Work_sector::where('company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Work_sector::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Work_sector::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Work_sector::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('work_sector.list',$data);
    }

    public function add(){
        $data = [];
        return view('work_sector.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Work_sector::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Work_sector::create($saveData);
        
            toastr()->success('Work sector added successfully.');
            return redirect()->route('work_sector');
        }else{
            toastr()->warning('Work sector already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Work_sector::where('id',$request->id)->first();
        return view('work_sector.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Work_sector::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Work sector updated successfully.');
            return redirect()->route('work_sector');
        }else{
            toastr()->warning('Seal type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Work_sector::where('id',$id)->delete();
        toastr()->success('Work sector deleted successfully.');
        return redirect()->route('work_sector');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Work_sector::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Work sector status change successfully.');
        return redirect()->route('work_sector');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Work_sector::create([
                'name'  => $data['NAME'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('work_sector');
    }
}
