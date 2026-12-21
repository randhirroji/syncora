<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Business_type;
use App\Models\Country;

class Business_typeController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Business_type::select(['business_types.*','countries.name as country_name'])
                        ->leftJoin('countries', 'countries.id', '=', 'business_types.country_id');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['business_types.name', 'countries.name'], $request);
        $data['list'] = $query->orderBy('business_types.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = Business_type::count();
        $data['active_count'] = Business_type::where('status',1)->count();
        $data['recently_added'] = Business_type::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('business_type.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('business_type.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Business_type::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['country_id'] = $request->country_id;
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Business_type::create($saveData);
        
            toastr()->success('Business type added successfully.');
            return redirect()->route('business_type');
        }else{
            toastr()->warning('Business type already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Business_type::where('id',$request->id)->first();
        return view('business_type.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Business_type::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['country_id'] = $request->country_id;
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Business type updated successfully.');
            return redirect()->route('business_type');
        }else{
            toastr()->warning('Seal type already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Business_type::where('id',$id)->delete();
        toastr()->success('Business type deleted successfully.');
        return redirect()->route('business_type');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Business_type::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Business type status change successfully.');
        return redirect()->route('business_type');
    }
    
}
