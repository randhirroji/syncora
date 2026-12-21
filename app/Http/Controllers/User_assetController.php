<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_asset;
use App\Models\User;
use App\Models\User_asset_type;
use App\Models\User_asset_maintenance;
use App\Models\User_asset_history;

class User_assetController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = User_asset::select(['user_assets.*','users.title as user_title','users.first_name','users.middle_name','users.last_name','user_asset_types.name as user_asset_type_name'])
                            ->leftJoin('users', 'user_assets.user_id', '=', 'users.id')
                            ->leftJoin('user_asset_types', 'user_assets.asset_type_id', '=', 'user_asset_types.id')
                            ->where('user_assets.company_id',session()->get('pmz_user_company_id'));

        $data['total_count'] = (clone $query)->count();
        $data['allocated_count'] = (clone $query)->whereNotNull('user_assets.user_id')->count();
        $data['maintenance_count'] = (clone $query)->where('user_assets.status', 3)->count();
        $data['available_count'] = (clone $query)->whereNull('user_assets.user_id')->where('user_assets.status', 1)->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_assets.status', $request, ['1', '0', '2', '3']);
        $search = $this->applyTableSearch($query, ['user_assets.name', 'user_asset_types.name', 'users.first_name', 'users.last_name'], $request);

        $data['list'] = $query->orderBy('user_assets.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('user_asset.list',$data);
    }

    public function add(){
        $data = [];
        $data['asset_type_list'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();


        return view('user_asset.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = User_asset::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['asset_type_id'] = $request->asset_type_id;
            $saveData['user_id'] = $request->user_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['type'] = $request->type;
            $saveData['status'] = $request->status;

            $user_asset = User_asset::create($saveData);

            if($request->user_id){
                $saveData = [];
                $saveData['user_asset_id'] = $user_asset->id;
                $saveData['user_id'] = $request->user_id;
                $saveData['start_date'] = date('Y-m-d');
                $saveData['status'] = 1;
                User_asset_history::create($saveData);
            }

            toastr()->success('Asset added successfully.');
            return redirect()->route('asset');
        }else{
            toastr()->warning('Asset already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['asset_type_list'] = User_asset_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['details'] = User_asset::where('id',$request->id)->first();
        if($data['details']){
            $at = User_asset_type::where('id', $data['details']->asset_type_id)->first();
            $data['details']->asset_type_name = ($at) ? $at->name : '';
        }
        return view('user_asset.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_asset::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['asset_type_id'] = $request->asset_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['type'] = $request->type;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Asset updated successfully.');
            return redirect()->route('asset');
        }else{
            toastr()->warning('Asset already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_asset::where('id',$id)->delete();
        toastr()->success('Asset deleted successfully.');
        return redirect()->route('asset');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_asset::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Asset status change successfully.');
        return redirect()->route('asset');
    }

    public function maintenance(Request $request){
        $data = [];
        $data['user_asset_id'] = $request->id;
        $query = User_asset_maintenance::select(['user_asset_maintenances.*','user_assets.name as user_asset_name'])
                            ->leftJoin('user_assets', 'user_assets.id', '=', 'user_asset_maintenances.user_asset_id')
                            ->where('user_assets.company_id',session()->get('pmz_user_company_id'))
                            ->where('user_asset_maintenances.user_asset_id',$request->id);
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_asset_maintenances.status', $request);
        $search = $this->applyTableSearch($query, ['user_assets.name', 'user_asset_maintenances.title', 'user_asset_maintenances.date', 'user_asset_maintenances.amount', 'user_asset_maintenances.description'], $request);
        $data['list'] = $query->orderBy('user_asset_maintenances.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('user_asset.maintenance',$data);
    }

    public function maintenance_save(Request $request){
        $input = $request->all();

        $project_version = User_asset_maintenance::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['user_asset_id'] = $request->user_asset_id;
            $saveData['date'] = $request->date;
            $saveData['title'] = $request->title;
            $saveData['amount'] = $request->amount;
            $saveData['description'] = $request->description;
            $project_version->update($saveData);

            toastr()->success('Asset maintenance updated successfully.');
        }else{

            $saveData = [];
            $saveData['user_asset_id'] = $request->user_asset_id;
            $saveData['date'] = $request->date;
            $saveData['title'] = $request->title;
            $saveData['amount'] = $request->amount;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            User_asset_maintenance::create($saveData);

            toastr()->success('Asset maintenance added successfully.');
        }
        return back()->withInput();
    }

    public function history(Request $request){
        $data = [];
        $data['user_asset_id'] = $request->id;
        $query = User_asset_history::select(['user_asset_histories.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users', 'user_asset_histories.user_id', '=', 'users.id')
                            ->leftJoin('user_assets', 'user_assets.id', '=', 'user_asset_histories.user_asset_id')
                            ->where('user_assets.company_id',session()->get('pmz_user_company_id'))
                            ->where('user_asset_histories.user_asset_id',$request->id);
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'user_asset_histories.status', $request);
        $search = $this->applyTableSearch($query, ['users.first_name', 'users.middle_name', 'users.last_name', 'user_asset_histories.start_date', 'user_asset_histories.end_date'], $request);
        $data['list'] = $query->orderBy('user_asset_histories.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        return view('user_asset.history',$data);
    }

    public function history_save(Request $request){
        $loginCheck = User_asset::where('id',$request->user_asset_id)->first();

        if($loginCheck){
            $saveData = [];
            $saveData['user_id'] = $request->user_id;
            $loginCheck->update($saveData);

            $asset_history = User_asset_history::where('user_asset_id',$request->user_asset_id)->where('status',1)->first();

            if($asset_history){
                $asset_history->update(['status'=>0,'end_date'=>date('Y-m-d')]);
            }

            if($request->user_id){
                $saveData = [];
                $saveData['user_asset_id'] = $request->user_asset_id;
                $saveData['user_id'] = $request->user_id;
                $saveData['start_date'] = date('Y-m-d');
                $saveData['status'] = 1;
                User_asset_history::create($saveData);
            }
            

            toastr()->success('Asset user changed successfully.');
        }else{

            
        }
        return back()->withInput();
    }
    
}
