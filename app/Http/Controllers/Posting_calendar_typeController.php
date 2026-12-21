<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Posting_calendar_type;

class Posting_calendar_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Posting_calendar_type::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');
        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['new_this_month'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name', 'description'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('posting_calendar_types.list',$data);
    }

    public function add(){
        $data = [];
        return view('posting_calendar_types.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Posting_calendar_type::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            Posting_calendar_type::create($saveData);
        
            toastr()->success('Posting calendar type added successfully.');
            return redirect()->route('posting_calendar_types');
        }else{
            toastr()->warning('Posting calendar type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Posting_calendar_type::where('id',$request->id)->first();
        return view('posting_calendar_types.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Posting_calendar_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Posting calendar type updated successfully.');
            return redirect()->route('posting_calendar_types');
        }else{
            toastr()->warning('Posting calendar type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Posting_calendar_type::where('id',$id)->delete();
        toastr()->success('Posting calendar type deleted successfully.');
        return redirect()->route('posting_calendar_types');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Posting_calendar_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Posting calendar type status change successfully.');
        return redirect()->route('posting_calendar_types');
    }
}
