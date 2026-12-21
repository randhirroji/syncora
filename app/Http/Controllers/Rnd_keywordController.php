<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Rnd_keyword;

class Rnd_keywordController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Rnd_keyword::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('rnd_keyword.list',$data);
    }

    public function add(){
        $data = [];
        return view('rnd_keyword.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Rnd_keyword::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Rnd_keyword::create($saveData);
        
            toastr()->success('Rnd keyword added successfully.');
            return redirect()->route('rnd_keyword');
        }else{
            toastr()->warning('Rnd keyword already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Rnd_keyword::where('id',$request->id)->first();
        return view('rnd_keyword.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Rnd_keyword::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Rnd keyword updated successfully.');
            return redirect()->route('rnd_keyword');
        }else{
            toastr()->warning('Rnd keyword already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Rnd_keyword::where('id',$id)->delete();
        toastr()->success('Rnd keyword deleted successfully.');
        return redirect()->route('rnd_keyword');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Rnd_keyword::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Rnd keyword status change successfully.');
        return redirect()->route('rnd_keyword');
    }
}
