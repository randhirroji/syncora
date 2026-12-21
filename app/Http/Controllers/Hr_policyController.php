<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Hr_policy;

class Hr_policyController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $query = Hr_policy::where('company_id',$companyId);

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['title', 'policy_date', 'remark'], $request);

        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Hr_policy::where('company_id',$companyId)->count();
        $data['active_count'] = Hr_policy::where('company_id',$companyId)->where('status',1)->count();
        $data['recently_updated'] = Hr_policy::where('company_id',$companyId)->whereMonth('updated_at', date('m'))->whereYear('updated_at', date('Y'))->count();
        $data['recently_added'] = Hr_policy::where('company_id',$companyId)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('hr_policy.list',$data);
    }

    public function add(){
        $data = [];
        return view('hr_policy.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Hr_policy::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (!$loginCheck){

            $saveData = [];
            if ($image = $request->file('upload_file')){
                $saveData['upload_file'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/policy');
                $image->move($destinationPath, $saveData['upload_file']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['remark'] = $request->remark;
            $saveData['policy_date'] = $request->policy_date;
            $saveData['status'] = $request->status;

            Hr_policy::create($saveData);
            
            toastr()->success('Hr policy added successfully.');
            return redirect()->route('hr_policy');
        }else{
            toastr()->warning('Hr policy already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Hr_policy::where('id',$request->id)->first();
        return view('hr_policy.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Hr_policy::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('upload_file')){
                $saveData['upload_file'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/policy');
                $image->move($destinationPath, $saveData['upload_file']);

                if($loginCheck->upload_file){
                    if (file_exists(public_path('uploads/policy/'.$loginCheck->upload_file))) {
                        unlink(public_path('uploads/policy/'.$loginCheck->upload_file));
                    }
                }
            }
            $saveData['title'] = $request->title;
            $saveData['remark'] = $request->remark;
            $saveData['policy_date'] = $request->policy_date;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Hr policy updated successfully.');
            return redirect()->route('hr_policy');
        }else{
            toastr()->warning('Hr policy already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Hr_policy::where('id',$id)->delete();
        toastr()->success('Hr policy deleted successfully.');
        return redirect()->route('hr_policy');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Hr_policy::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Hr policy status change successfully.');
        return redirect()->route('hr_policy');
    }
    
}
