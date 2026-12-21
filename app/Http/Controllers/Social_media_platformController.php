<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Social_media_platform;

class Social_media_platformController extends Controller
{

    public function list(Request $request){
        $data = [];
        if(session()->get('pmz_user_type') == 'super_admin'){
            $query = Social_media_platform::select(['social_media_platforms.*','companies.name as company_name'])
                ->leftJoin('companies', 'companies.id', '=', 'social_media_platforms.company_id')
                ->orderBy('social_media_platforms.created_at','DESC');
            $searchColumns = ['social_media_platforms.name', 'social_media_platforms.description', 'companies.name'];
        }else{
            $company_id = session()->get('pmz_user_company_id');
            $query = Social_media_platform::where(function ($query) use ($company_id) {
                            $query->where('company_id', $company_id)
                                  ->orWhereNull('company_id');
                        })->orderBy('created_at','DESC');
            $searchColumns = ['name', 'description'];
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('social_media_platforms.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('social_media_platforms.status', 0)->count();
        $data['new_this_month'] = (clone $query)->where('social_media_platforms.created_at', '>=', now()->startOfMonth())->count();
        $data['recently_added'] = $data['new_this_month'];

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'social_media_platforms.status', $request);
        $search = $this->applyTableSearch($query, $searchColumns, $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('social_media_platform.list',$data);
    }

    public function add(){
        $data = [];
        return view('social_media_platform.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Social_media_platform::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            if(session()->get('pmz_user_type') != 'super_admin'){
                $saveData['company_id'] = session()->get('pmz_user_company_id');
            }
            
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            Social_media_platform::create($saveData);
        
            toastr()->success('Social media platform added successfully.');
            return redirect()->route('social_media_platform');
        }else{
            toastr()->warning('Social media platform already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Social_media_platform::where('id',$request->id)->first();
        return view('social_media_platform.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Social_media_platform::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Social media platform updated successfully.');
            return redirect()->route('social_media_platform');
        }else{
            toastr()->warning('Social media platform already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Social_media_platform::where('id',$id)->delete();
        toastr()->success('Social media platform deleted successfully.');
        return redirect()->route('social_media_platform');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Social_media_platform::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Social media platform status change successfully.');
        return redirect()->route('social_media_platform');
    }
}
