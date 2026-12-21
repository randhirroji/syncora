<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Financial_year;

class Financial_yearController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Financial_year::where('company_id',session()->get('pmz_user_company_id'));
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['title', 'start_date', 'end_date'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['default_count'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('is_default',1)->count();
        $data['default_data'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('is_default',1)->first();
        return view('financial_year.list',$data);
    }

    public function add(){
        $data = [];
        return view('financial_year.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['is_default'] = $request->is_default;
            $saveData['status'] = $request->status;

            Financial_year::create($saveData);
            toastr()->success('Financial year added successfully.');
            return redirect()->route('financial_year');
        }else{
            toastr()->warning('Financial year already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Financial_year::where('id',$request->id)->first();
        return view('financial_year.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Financial_year::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['is_default'] = $request->is_default;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Financial Year updated successfully.');
            return redirect()->route('financial_year');
        }else{
            toastr()->warning('Financial Year already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Financial_year::where('id',$id)->delete();
        toastr()->success('Financial year deleted successfully.');
        return redirect()->route('financial_year');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Financial_year::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Financial year status change successfully.');
        return redirect()->route('financial_year');
    }

    public function download_csv(){
        $fileName = 'financial_year.csv';

        $query = Financial_year::orderBy('created_at','DESC');
        if (session()->get('pmz_user_company_id')) {
            $query->where('company_id', session()->get('pmz_user_company_id'));
        }
        $list = $query->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($list) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["ID","Title","Start Date","End Date","Description","Is Default","Created Date","Status"]);
            foreach ($list as $row) {
                $isDefault = ($row->is_default == 1) ? 'Yes' : 'No';
                $status = ($row->status == 1) ? 'Active' : 'Inactive';
                fputcsv($file, [
                    $row->id,
                    $row->title,
                    $row->start_date,
                    $row->end_date,
                    $row->description,
                    $isDefault,
                    $row->created_at,
                    $status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
}
