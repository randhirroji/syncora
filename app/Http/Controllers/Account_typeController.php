<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_account_type;
use App\Models\Country;

class Account_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Company_account_type::select(['company_account_types.*','countries.name as country_name','companies.name as company_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_account_types.country_id')
                ->leftJoin('companies', 'companies.id', '=', 'company_account_types.company_id');
        $companyId = $this->applyCompanyFilter($query, 'company_account_types.company_id', $request, 'global');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'company_account_types.status', $request);
        $search = $this->applyTableSearch($query, ['company_account_types.name', 'countries.name', 'companies.name'], $request);
        $data['list'] = $query->orderBy('company_account_types.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['company_id'] = $companyId;
        $data['company_options'] = $this->getCompanyFilterOptions();
        $data['total_count'] = Company_account_type::count();
        $data['active_count'] = Company_account_type::where('status',1)->count();
        $data['country_list'] = Company_account_type::select(['company_account_types.country_id','countries.name as name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_account_types.country_id')
                ->groupBy('company_account_types.country_id')->get();
        $data['recently_added'] = Company_account_type::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('account_type.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->orderBy('name','ASC')->get();
        return view('account_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Company_account_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Company_account_type::create($saveData);
            toastr()->success('Account Type added successfully.');
            return redirect()->route('account_type');
        }else{
            toastr()->warning('Account Type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->orderBy('name','ASC')->get();
        $data['details'] = Company_account_type::select(['company_account_types.*','countries.name as country_name'])
                ->leftJoin('countries', 'countries.id', '=', 'company_account_types.country_id')
                ->where('company_account_types.id',$request->id)->first();
        return view('account_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Company_account_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Account Type updated successfully.');
            return redirect()->route('account_type');
        }else{
            toastr()->warning('Branch role already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Company_account_type::where('id',$id)->delete();
        toastr()->success('Account Type deleted successfully.');
        return redirect()->route('account_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Company_account_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Account Type status change successfully.');
        return redirect()->route('account_type');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Company_account_type::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'description'  => $data['DESCRIPTION'],
                'company_id'=>$request->company_id,
                'status'  => $data['STATUS']
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('account_type');
    }
    
}
