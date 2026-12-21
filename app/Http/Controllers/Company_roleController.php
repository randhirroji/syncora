<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Company_role;

class Company_roleController extends Controller
{

    public function list(Request $request){
        $data = [];
        $data['search_user_id'] = $request->search_user_id;

        $query = Company_role::select(['company_roles.*','companies.name as company_name'])
                                ->leftJoin('companies', 'companies.id', '=', 'company_roles.company_id');


        if($data['search_user_id'] == 1){
            $query->where('company_roles.company_id',null);
        }else if($data['search_user_id'] == 2){
            $query->where('company_roles.company_id','!=',null);
        }

        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, [
            'company_roles.name',
            'companies.name',
        ], $request);

        $data['list'] = $query->orderBy('company_roles.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Company_role::count();
        $data['active_count'] = Company_role::where('status',1)->count();
        $data['recently_added'] = Company_role::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('company_role.list',$data);
    }

    public function add(){
        $data = [];
        return view('company_role.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Company_role::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Company_role::create($saveData);
            toastr()->success('Company role added successfully.');
            return redirect()->route('company_role');
        }else{
            toastr()->warning('Company role already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Company_role::where('id',$request->id)->first();
        return view('company_role.edit',$data);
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
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Company role updated successfully.');
            return redirect()->route('company_role');
        }else{
            toastr()->warning('Company role already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Company_role::where('id',$id)->delete();
        toastr()->success('Company role deleted successfully.');
        return redirect()->route('company_role');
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

        toastr()->success('Company role status change successfully.');
        return redirect()->route('company_role');
    }

    public function download_csv(){
        $fileName = 'company_roles.csv';

        $list = Company_role::select(['company_roles.*','companies.name as company_name'])
                ->leftJoin('companies', 'companies.id', '=', 'company_roles.company_id')
                ->orderBy('company_roles.created_at','DESC')
                ->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($list) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["ID","Name","Company Name","Description","Status","Created Date"]);
            foreach ($list as $row) {
                $status = ($row->status == 1) ? 'Active' : 'Inactive';
                fputcsv($file, [
                    $row->id,
                    $row->name,
                    $row->company_name,
                    $row->description,
                    $status,
                    $row->created_at
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}
