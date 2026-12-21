<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Bug;
use App\Models\User;
use App\Models\Company;

class BugController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Bug::select(['bugs.*','companies.name as company_name','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('companies', 'companies.id', '=', 'bugs.company_id')
                            ->leftJoin('users', 'users.id', '=', 'bugs.user_id');

        if(session()->get('pmz_user_type') == 'company'){
            $query->where('bugs.company_id',session()->get('pmz_user_company_id'));
        }else if(session()->get('pmz_user_type') == 'user'){
            $query->where('bugs.company_id',session()->get('pmz_user_company_id'));
            $query->where('bugs.user_id',session()->get('pmz_user_id'));
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('bugs.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('bugs.status', 0)->count();
        $data['this_month_count'] = (clone $query)->whereMonth('bugs.created_at', date('m'))->whereYear('bugs.created_at', date('Y'))->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'bugs.status', $request);
        $search = $this->applyTableSearch($query, ['bugs.title', 'bugs.description', 'bugs.link', 'companies.name', 'users.first_name', 'users.last_name'], $request);

        $data['list'] = $query->orderBy('bugs.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('bug.list',$data);
    }

    public function add(){
        $data = [];
        $data['company_list'] = Company::where('status',1)->where('companies.is_update',1)->where('companies.is_verified',1)->get();
        $data['user_list'] = [];
        return view('bug.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        // $loginCheck = Bug::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (1){

            $saveData = [];
            if(session()->get('pmz_user_type') == 'super_admin'){
                $saveData['company_id'] = $request->company_id;
                $saveData['user_id'] = $request->user_id;
            }else if(session()->get('pmz_user_type') == 'company'){
                $saveData['company_id'] = session()->get('pmz_user_company_id');
            }else{
                $saveData['company_id'] = session()->get('pmz_user_company_id');
                $saveData['user_id'] = session()->get('pmz_user_id');
            }
            
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $saveData['status'] = $request->status;

            $role = Bug::create($saveData);
            
            toastr()->success('Bug added successfully.');
            return redirect()->route('bug');
        }else{
            toastr()->warning('Bug already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Bug::where('id',$request->id)->first();
        
        $data['company_list'] = Company::where('status',1)->where('companies.is_update',1)->where('companies.is_verified',1)->get();
        $data['user_list'] = User::where('users.company_id',$data['details']->company_id)
                ->where('users.is_update',1)->where('users.is_verified',1)
                ->where('users.status','!=',2)->get();
        return view('bug.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        // $input = $request->all();
        $loginCheck = Bug::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if(session()->get('pmz_user_type') == 'super_admin'){
                $saveData['company_id'] = $request->company_id;
                $saveData['user_id'] = $request->user_id;
            }else if(session()->get('pmz_user_type') == 'company'){
                $saveData['company_id'] = session()->get('pmz_user_company_id');
            }else{
                $saveData['company_id'] = session()->get('pmz_user_company_id');
                $saveData['user_id'] = session()->get('pmz_user_id');
            }
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Bug updated successfully.');
            return redirect()->route('bug');
        }else{
            toastr()->warning('Bug already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Bug::where('id',$id)->delete();
        toastr()->success('Bug deleted successfully.');
        return redirect()->route('bug');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Bug::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Bug status change successfully.');
        return redirect()->route('bug');
    }
    
}
