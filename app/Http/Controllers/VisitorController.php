<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

use App\Models\Company_visitor;
use App\Models\Country;

class VisitorController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Company_visitor::where('company_id',session()->get('pmz_user_company_id'));
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['first_name', 'middle_name', 'last_name', 'company_name', 'company_email', 'company_mobile', 'visit_date'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Company_visitor::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Company_visitor::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Company_visitor::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('visitor.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('visitor.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'visit_date' => 'required',
                        ]);

        if (1){

            $saveData = [];
            if ($image = $request->file('photo')){
                $saveData['photo'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/visitor/thumbnail');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['photo']);


                $destinationPath = public_path('/uploads/visitor');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $saveData['photo']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['company_mobile'] = $request->company_mobile ?? '';
            $saveData['company_email'] = $request->company_email;
            $saveData['company_name'] = $request->company_name;
            $saveData['address'] = $request->address;
            $saveData['visit_date'] = $request->visit_date;
            $saveData['check_in'] = $request->check_in;
            $saveData['check_out'] = $request->check_out;
            $saveData['purpose'] = $request->purpose;
            $saveData['vehicle_number'] = $request->vehicle_number;
            $saveData['status'] = $request->status ?? 1;

            $client = Company_visitor::create($saveData);
        
            toastr()->success('Visitor added successfully.');
            return redirect()->route('visitor');
        }else{
            toastr()->warning('Visitor already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Company_visitor::where('id',$request->id)->first();
        if(!$data['details']){
            toastr()->warning('Visitor not found.');
            return redirect()->route('visitor');
        }
        $data['details']->country_name = '';
        if(!empty($data['details']->country_id)){
            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_name = ($country)?$country->name:'';
        }
        return view('visitor.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required',
                            'first_name' => 'required',
                            'last_name' => 'required',
                            'visit_date' => 'required',
                        ]);

        $loginCheck = Company_visitor::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('photo')){
                $saveData['photo'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/visitor/thumbnail');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['photo']);


                $destinationPath = public_path('/uploads/visitor');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $saveData['photo']);

                if($loginCheck->photo){
                    if (file_exists(public_path('uploads/visitor/'.$loginCheck->photo))) {
                        unlink(public_path('uploads/visitor/'.$loginCheck->photo));
                    }
                    if (file_exists(public_path('uploads/visitor/thumbnail/'.$loginCheck->photo))) {
                        unlink(public_path('uploads/visitor/thumbnail/'.$loginCheck->photo));
                    }
                }
            }
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['company_mobile'] = $request->company_mobile ?? '';
            $saveData['company_email'] = $request->company_email;
            $saveData['company_name'] = $request->company_name;
            $saveData['address'] = $request->address;
            $saveData['visit_date'] = $request->visit_date;
            $saveData['check_in'] = $request->check_in;
            $saveData['check_out'] = $request->check_out;
            $saveData['purpose'] = $request->purpose;
            $saveData['vehicle_number'] = $request->vehicle_number;
            $saveData['status'] = $request->status ?? 1;

            $loginCheck->update($saveData);
            toastr()->success('Visitor updated successfully.');
            return redirect()->route('visitor');
        }else{
            toastr()->warning('Visitor not found.');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Company_visitor::where('id',$id)->delete();
        toastr()->success('Visitor deleted successfully.');
        return redirect()->route('visitor');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Company_visitor::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Visitor status changed successfully.');
        return redirect()->route('visitor');
    }
    
}
