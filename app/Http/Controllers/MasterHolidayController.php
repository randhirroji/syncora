<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Holiday_master;
use App\Models\Country;

class MasterHolidayController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Holiday_master::select(['holiday_masters.*','countries.name as country_name','companies.name as company_name'])
                        ->leftJoin('countries', 'countries.id', '=', 'holiday_masters.country_id')
                        ->leftJoin('companies', 'companies.id', '=', 'holiday_masters.company_id');
        $perPage = $this->getPerPage($request);
        $companyId = $this->applyCompanyFilter($query, 'holiday_masters.company_id', $request, 'global');
        $status = $this->applyStatusFilter($query, 'holiday_masters.status', $request);
        $search = $this->applyTableSearch($query, ['holiday_masters.name', 'countries.name', 'companies.name'], $request);
        $data['list'] = $query->orderBy('holiday_masters.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['company_id'] = $companyId;
        $data['company_options'] = $this->getCompanyFilterOptions();
        $data['total_count'] = Holiday_master::count();
        $data['active_count'] = Holiday_master::where('status',1)->count();
        $data['recently_added'] = Holiday_master::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('master_holiday.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('master_holiday.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Holiday_master::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['country_id'] = $request->country_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Holiday_master::create($saveData);
        
            toastr()->success('Holiday master added successfully.');
            return redirect()->route('master_holiday');
        }else{
            toastr()->warning('Holiday master already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Holiday_master::select(['holiday_masters.*','countries.name as country_name'])
                        ->leftJoin('countries', 'countries.id', '=', 'holiday_masters.country_id')
                        ->where('holiday_masters.id',$request->id)->first();
        return view('master_holiday.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Holiday_master::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['country_id'] = $request->country_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Holiday master updated successfully.');
            return redirect()->route('master_holiday');
        }else{
            toastr()->warning('Holiday master already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Holiday_master::where('id',$id)->delete();
        toastr()->success('Holiday master deleted successfully.');
        return redirect()->route('master_holiday');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Holiday_master::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Holiday master status change successfully.');
        return redirect()->route('master_holiday');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');


        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Holiday_master::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'description'  => $data['DESCRIPTION'],
                'status'  => $data['STATUS']
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('master_holiday');
    }
    
}
