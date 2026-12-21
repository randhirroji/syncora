<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Vehicle_type;
use App\Models\Vehicle;

class VehicleController extends Controller
{

    public function list(){
        $data = [];
        $data['list'] = Vehicle::get();
        return view('admin.vehicle.list',$data);
    }

    public function add(){
        $data = [];
        $data['vehicle_type_list'] = Vehicle_type::where('status',1)->get();
        return view('admin.vehicle.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'vehicle_name' => 'required',
                            'vehicle_type_id' => 'required'
                        ]);

        $input = $request->all();

        $loginCheck = Vehicle::where('vehicle_name',$request->vehicle_name)->first();

        if (!$loginCheck){
            $saveData = [];
            $saveData['vehicle_name'] = $request->vehicle_name;
            $saveData['vehicle_type_id'] = $request->vehicle_type_id;
            $saveData['permit_type'] = $request->permit_type;
            $saveData['insurance_exp_date'] = $request->insurance_exp_date;
            $saveData['pollution_exp_date'] = $request->pollution_exp_date;
            $saveData['status'] = $request->status;

            if ($image = $request->file('vehicle_photo1')){
                $saveData['vehicle_photo1'] = '1'.time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/photo');
                $image->move($destinationPath, $saveData['vehicle_photo1']);
            }

            if ($image = $request->file('vehicle_photo2')){
                $saveData['vehicle_photo2'] = '2'.time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/photo');
                $image->move($destinationPath, $saveData['vehicle_photo2']);
            }

            if ($image = $request->file('pollution_file')){
                $saveData['pollution_file'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/pollution');
                $image->move($destinationPath, $saveData['pollution_file']);
            }

            if ($image = $request->file('insurance_file')){
                $saveData['insurance_file'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/insurance');
                $image->move($destinationPath, $saveData['insurance_file']);
            }

            Vehicle::create($saveData);
        
            toastr()->success('Vehicle added successfully.');
            return redirect()->route('admin.vehicle');
        }else{
            toastr()->warning('Vehicle already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Vehicle::where(
            [
                'id'=> $input['id']
            ])->first();
        $data['vehicle_type_list'] = Vehicle_type::where('status',1)->get();
        return view('admin.vehicle.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'vehicle_name' => 'required',
                            'vehicle_type_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Vehicle::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['vehicle_name'] = $request->vehicle_name;
            $saveData['vehicle_type_id'] = $request->vehicle_type_id;
            $saveData['permit_type'] = $request->permit_type;
            $saveData['insurance_exp_date'] = $request->insurance_exp_date;
            $saveData['pollution_exp_date'] = $request->pollution_exp_date;
            $saveData['status'] = $request->status;

            if ($image = $request->file('vehicle_photo1')){
                $saveData['vehicle_photo1'] = '1'.time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/photo');
                $image->move($destinationPath, $saveData['vehicle_photo1']);
                if($loginCheck->vehicle_photo1){
                    if (file_exists(public_path('uploads/vehicle/photo/'.$loginCheck->vehicle_photo1))) {
                        unlink(public_path('uploads/vehicle/photo/'.$loginCheck->vehicle_photo1));
                    }
                }
            }

            if ($image = $request->file('vehicle_photo2')){
                $saveData['vehicle_photo2'] = '2'.time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/photo');
                $image->move($destinationPath, $saveData['vehicle_photo2']);
                if($loginCheck->vehicle_photo2){
                    if (file_exists(public_path('uploads/vehicle/photo/'.$loginCheck->vehicle_photo2))) {
                        unlink(public_path('uploads/vehicle/photo/'.$loginCheck->vehicle_photo2));
                    }
                }
            }

            if ($image = $request->file('pollution_file')){
                $saveData['pollution_file'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/pollution');
                $image->move($destinationPath, $saveData['pollution_file']);
                if($loginCheck->pollution_file){
                    if (file_exists(public_path('uploads/vehicle/pollution/'.$loginCheck->pollution_file))) {
                        unlink(public_path('uploads/vehicle/pollution/'.$loginCheck->pollution_file));
                    }
                }
            }

            if ($image = $request->file('insurance_file')){
                $saveData['insurance_file'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/vehicle/insurance');
                $image->move($destinationPath, $saveData['insurance_file']);
                if($loginCheck->insurance_file){
                    if (file_exists(public_path('uploads/vehicle/insurance/'.$loginCheck->insurance_file))) {
                        unlink(public_path('uploads/vehicle/insurance/'.$loginCheck->insurance_file));
                    }
                }
            }
            $loginCheck->update($saveData);
            toastr()->success('Vehicle updated successfully.');
            return redirect()->route('admin.vehicle');
        }else{
            toastr()->warning('Vehicle does not match!');
            return back()->withInput();
        }
    }
    
}
