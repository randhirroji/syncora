<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Vendor;
use App\Models\User;
use App\Models\Vendor_type;
use App\Models\Vendor_user;
use App\Models\Country;

class VendorsController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $vendorTypeId = trim((string) $request->vendor_type_id);

        $data['vendor_type_id'] = $vendorTypeId;
        $data['vendor_type_list'] = Vendor_type::where('status', 1)
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', $companyId)
                  ->orWhereNull('company_id');
            })->orderBy('type_name', 'ASC')->get();

        $query = Vendor::select(['vendors.*', 'vendor_types.type_name as vendor_type_name'])
            ->leftJoin('vendor_types', 'vendor_types.id', '=', 'vendors.vendor_type_id')
            ->where('vendors.company_id', $companyId);

        if ($vendorTypeId !== '') {
            $query->where('vendors.vendor_type_id', $vendorTypeId);
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('vendors.status', 1)->count();
        $data['recently_added'] = (clone $query)->whereMonth('vendors.created_at', date('m'))->whereYear('vendors.created_at', date('Y'))->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'vendors.status', $request);
        $search = $this->applyTableSearch($query, ['vendors.name', 'vendors.email', 'vendors.phone', 'vendor_types.type_name'], $request);
        $data['list'] = $query->orderBy('vendors.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('vendors.list',$data);
    }

    public function add(){
        $data = [];
        $data['vendor_type_list'] = Vendor_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['country_list'] = Country::where('status',1)->get();
        return view('vendors.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required',
                            'vendor_type_id' => 'required',
                            'email' => 'required',
                            'phone' => 'required',
                            'associated_for' => 'required'
                        ]);
        $loginCheck = Vendor::where('company_id',session()->get('pmz_user_company_id'))->where('email',$request->email)->first();
        $input = $request->all();
        if (!$loginCheck){
            $users = $request->users;
            $user_ids = "";
            if($users){
                if (count($users) > 0) {
                    $user_ids   = '';
                    foreach ($users as $key => $val) {
                        $user_ids   .= $val.',';
                    }
                    $user_ids = rtrim($user_ids,',');
                }
            }
            
            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['vendor_type_id'] = $request->vendor_type_id;
            $saveData['name'] = $request->name;
            $saveData['email'] = $request->email;
            $saveData['country_id'] = $request->country_id;
            $saveData['phone'] = $request->phone;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_phone'] = $request->alt_phone;
            $saveData['associated_for'] = $request->associated_for;
            $saveData['notes'] = $request->notes;
            $saveData['assigned_user'] = $user_ids;
            $saveData['status'] = $request->status;
            // dd($saveData);
            Vendor::create($saveData);
        
            toastr()->success('Vendor added successfully.');
            return redirect()->route('vendors');
        }else{
            toastr()->warning('Vendor already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Vendor::where('id',$request->id)->first();
        if($data['details']){
            $vt = Vendor_type::where('id', $data['details']->vendor_type_id)->first();
            $data['details']->vendor_type_name = ($vt) ? $vt->type_name : '';
        }
        $data['vendor_type_list'] = Vendor_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['user_list'] = User::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['country_list'] = Country::where('status',1)->get();
        return view('vendors.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required',
                            'vendor_type_id' => 'required',
                            'email' => 'required',
                            'phone' => 'required',
                            'associated_for' => 'required'
                        ]);

                $input = $request->all();
        $loginCheck = Vendor::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['vendor_type_id'] = $request->vendor_type_id;
            $saveData['name'] = $request->name;
            $saveData['email'] = $request->email;
            $saveData['country_id'] = $request->country_id;
            $saveData['phone'] = $request->phone;
            $saveData['alt_country_id'] = $request->alt_country_id;
            $saveData['alt_phone'] = $request->alt_phone;
            $saveData['associated_for'] = $request->associated_for;
            $saveData['notes'] = $request->notes;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Vendor updated successfully.');
            return redirect()->route('vendors');
        }else{
            toastr()->warning('Vendor already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Vendor::where('id',$id)->delete();
        toastr()->success('Vendor deleted successfully.');
        return redirect()->route('vendors');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Vendor::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Vendor status change successfully.');
        return redirect()->route('vendors');
    }
    
}
