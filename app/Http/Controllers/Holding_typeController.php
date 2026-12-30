<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_holding_type;
use App\Models\Country;

class Holding_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Company_holding_type::select(['company_holding_types.*','countries.name as country_name','companies.name as company_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_holding_types.country_id')
                ->leftJoin('companies', 'companies.id', '=', 'company_holding_types.company_id');
        $companyId = $this->applyCompanyFilter($query, 'company_holding_types.company_id', $request, 'global');
        $status = $this->applyStatusFilter($query, 'company_holding_types.status', $request);
        $search = $this->applyTableSearch($query, ['company_holding_types.name', 'countries.name', 'companies.name'], $request);
        $data['list'] = $query->orderBy('company_holding_types.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['company_id'] = $companyId;
        $data['company_options'] = $this->getCompanyFilterOptions();
        $data['total_count'] = Company_holding_type::count();
        $data['active_count'] = Company_holding_type::where('status',1)->count();
        $data['country_list'] = Company_holding_type::select(['company_holding_types.country_id','countries.name as name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_holding_types.country_id')
                ->groupBy('company_holding_types.country_id')->get();
        $data['recently_added'] = Company_holding_type::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('holding_type.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('holding_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Company_holding_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Company_holding_type::create($saveData);
            toastr()->success('Holding type added successfully.');
            return redirect()->route('holding_type');
        }else{
            toastr()->warning('Holding type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Company_holding_type::select(['company_holding_types.*','countries.name as country_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_holding_types.country_id')
                ->where('company_holding_types.id',$request->id)->first();
        return view('holding_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Company_holding_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Holding type updated successfully.');
            return redirect()->route('holding_type');
        }else{
            toastr()->warning('Holding type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Company_holding_type::where('id',$id)->delete();
        toastr()->success('Branch role deleted successfully.');
        return redirect()->route('holding_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Company_holding_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Holding type status change successfully.');
        return redirect()->route('holding_type');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Company_holding_type::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'description'  => $data['DESCRIPTION'],
                'company_id'=>$request->company_id,
                'status'  => $data['STATUS']
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('holding_type');
    }
    
}
