<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Country;

class CountryController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Country::query();
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['name', 'sortname', 'phonecode', 'currency_name', 'currency_symbol'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Country::count();
        $data['active_count'] = Country::where('status',1)->count();
        $data['recently_added'] = Country::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('country.list',$data);
    }

    public function add(){
        $data = [];
        return view('country.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = Country::where(
            [
                'name'=> $input['name']
            ])->first();

        if (!$loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['sortname'] = $request->sortname;
            $saveData['phonecode'] = $request->phonecode;
            $saveData['currency_code'] = $request->currency_code;
            $saveData['currency_name'] = $request->currency_name;
            $saveData['currency_symbol'] = $request->currency_symbol;
            $saveData['status'] = $request->status;

            Country::create($saveData);
        
            toastr()->success('Country added successfully.');
            return redirect()->route('country');
        }else{
            toastr()->warning('Country already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Country::where(
            [
                'id'=> $input['id']
            ])->first();
        return view('country.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Country::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['sortname'] = $request->sortname;
            $saveData['phonecode'] = $request->phonecode;
            $saveData['currency_code'] = $request->currency_code;
            $saveData['currency_name'] = $request->currency_name;
            $saveData['currency_symbol'] = $request->currency_symbol;
            $saveData['status'] = $request->status;
            
            $loginCheck->update($saveData);
            toastr()->success('Country updated successfully.');
            return redirect()->route('country');
        }else{
            toastr()->warning('Country already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Country::where('id',$id)->delete();
        toastr()->success('Country deleted successfully.');
        return redirect()->route('country');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Country::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Country status change successfully.');
        return redirect()->route('country');
    }


    public function download_csv(){
        $fileName = 'country.csv';
        
        $list = Country::get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($list) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["ID","Name","Sort Name","Phone Code","Currency Code","Currency Name","Currency Symbol","Created Date","Status"]);
            foreach ($list as $key => $row) {
                $status = ($row->status == 1)?'Active':'Inactive';
                fputcsv($file, [$row->id,$row->name,$row->sortname,$row->phonecode,$row->currency_code,$row->currency_name,$row->currency_symbol,$row->created_at,$status]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}
