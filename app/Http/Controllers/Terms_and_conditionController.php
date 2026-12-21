<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Terms_and_condition;
use App\Models\Terms_and_condition_accept;

class Terms_and_conditionController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['title'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['total_count'] = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('terms_and_condition.list',$data);
    }

    public function add(){
        $data = [];
        return view('terms_and_condition.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Terms_and_condition::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Terms_and_condition::create($saveData);
            
            toastr()->success('Terms and condition added successfully.');
            return redirect()->route('terms_and_condition');
        }else{
            toastr()->warning('Terms and condition already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Terms_and_condition::where('id',$request->id)->first();
        return view('terms_and_condition.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Terms_and_condition::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Terms and condition updated successfully.');
            return redirect()->route('terms_and_condition');
        }else{
            toastr()->warning('Terms and condition already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Terms_and_condition::where('id',$id)->delete();
        toastr()->success('Terms and condition deleted successfully.');
        return redirect()->route('terms_and_condition');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Terms_and_condition::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Terms and condition status change successfully.');
        return redirect()->route('terms_and_condition');
    }

    public function view(Request $request){
        $data = [];
        $data['list'] = Terms_and_condition_accept::select(['terms_and_condition_accepts.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users', 'terms_and_condition_accepts.user_id', '=', 'users.id')
                            ->where('team_and_condition_id',$request->id)->orderBy('created_at','DESC')->get();
        return view('terms_and_condition.view',$data);
    }
    
}
