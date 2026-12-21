<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Lead_type;

class Lead_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $baseQuery = Lead_type::query();
        $data['total_count'] = (clone $baseQuery)->count();
        $data['active_count'] = (clone $baseQuery)->where('status',1)->count();
        $data['inactive_count'] = (clone $baseQuery)->where('status',0)->count();
        $data['recently_added'] = (clone $baseQuery)->where('created_at','>=',now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($baseQuery, 'status', $request);
        $search = $this->applyTableSearch($baseQuery, ['name'], $request);
        $data['list'] = $baseQuery->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('lead_type.list',$data);
    }

    public function add(){
        $data = [];
        return view('lead_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Lead_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Lead_type::create($saveData);
        
            toastr()->success('Lead type added successfully.');
            return redirect()->route('lead_type');
        }else{
            toastr()->warning('Lead type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Lead_type::where('id',$request->id)->first();
        return view('lead_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Lead_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Lead type updated successfully.');
            return redirect()->route('lead_type');
        }else{
            toastr()->warning('Lead type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Lead_type::where('id',$id)->delete();
        toastr()->success('Lead type deleted successfully.');
        return redirect()->route('lead_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Lead_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Lead type status change successfully.');
        return redirect()->route('lead_type');
    }
    
}
