<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Hosting;

class HostingController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $query = Hosting::where('company_id', $companyId)->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name', 'description', 'username', 'link'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Hosting::where('company_id', $companyId)->count();
        $data['active_count'] = Hosting::where('company_id', $companyId)->where('status',1)->count();
        $data['recently_added'] = Hosting::where('company_id', $companyId)->where('status',1)->whereMonth('end_date','<=', date('m'))->whereYear('end_date','<=', date('Y'))->count();
        $data['recently_expired'] = Hosting::where('company_id', $companyId)->where('status',1)->whereMonth('end_date','<=', date('m'))->whereYear('end_date','<=', date('Y'))->orderBy('end_date','ASC')->first();
        return view('hosting.list',$data);
    }

    public function add(){
        $data = [];
        return view('hosting.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Hosting::where('name',$request->name)->first();
        $input = $request->all();

        // dd($input);
        
        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['username'] = $request->username;
            $saveData['password'] = $request->password;
            $saveData['link'] = $request->link;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Hosting::create($saveData);
            toastr()->success('Hosting added successfully.');
            return redirect()->route('hosting');
        }else{
            toastr()->warning('Hosting already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Hosting::where('id',$request->id)->first();
        return view('hosting.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Hosting::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['username'] = $request->username;
            $saveData['password'] = $request->password;
            $saveData['link'] = $request->link;
            $saveData['start_date'] = $request->start_date;
            $saveData['end_date'] = $request->end_date;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Hosting updated successfully.');
            return redirect()->route('hosting');
        }else{
            toastr()->warning('Hosting already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Hosting::where('id',$id)->delete();
        toastr()->success('Hosting deleted successfully.');
        return redirect()->route('hosting');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Hosting::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Hosting status change successfully.');
        return redirect()->route('hosting');
    }
    
}
