<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_bank;
use App\Models\Country;

class BankController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Company_bank::select(['company_banks.*','countries.name as country_name','companies.name as company_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_banks.country_id')
                ->leftJoin('companies', 'companies.id', '=', 'company_banks.company_id');
        $companyId = $this->applyCompanyFilter($query, 'company_banks.company_id', $request, 'global');
        $status = $this->applyStatusFilter($query, 'company_banks.status', $request);
        $search = $this->applyTableSearch($query, ['company_banks.name', 'countries.name', 'companies.name'], $request);
        $data['list'] = $query->orderBy('company_banks.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['company_id'] = $companyId;
        $data['company_options'] = $this->getCompanyFilterOptions();
        $data['total_count'] = Company_bank::count();
        $data['active_count'] = Company_bank::where('status',1)->count();
        $data['country_list'] = Company_bank::select(['company_banks.country_id','countries.name as name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_banks.country_id')
                ->groupBy('company_banks.country_id')->get();
        $data['recently_added'] = Company_bank::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('bank.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('bank.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Company_bank::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Company_bank::create($saveData);
            toastr()->success('Bank added successfully.');
            return redirect()->route('bank');
        }else{
            toastr()->warning('Bank already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Company_bank::select(['company_banks.*','countries.name as country_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_banks.country_id')
                ->where('company_banks.id',$request->id)->first();
        return view('bank.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Company_bank::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Bank updated successfully.');
            return redirect()->route('bank');
        }else{
            toastr()->warning('Bank already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Company_bank::where('id',$id)->delete();
        toastr()->success('Bank deleted successfully.');
        return redirect()->route('bank');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Company_bank::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Bank status change successfully.');
        return redirect()->route('bank');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');


        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Company_bank::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'description'  => $data['DESCRIPTION'],
                'status'  => $data['STATUS']
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('bank');
    }
    
}
