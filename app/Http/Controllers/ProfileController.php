
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Admin;

class ProfileController extends Controller
{
	

    public function settings(){
        $data['options'] = Option::orderBy('id','asc')->get();
        return view('admin.settings',$data);
    }

    public function update_settings(Request $request){
        $input = Arr::except($request->all(), ['_token']);
        foreach( $input as $key=>$item){
            if ($key=='site_logo' || $key=='mock_exams_icon' || $key=='ifa_tools_icon'){
                if ($image = $request->file($key)){
                    $logoname = $key.'_'.time().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/uploads/logo/thumbnail');
                    $img = Image::make($image->getRealPath());
                    $img->resize(100, null, function ($constraint) {
                        $constraint->aspectRatio();
                    })->save($destinationPath.'/'.$logoname);


                    $destinationPath = public_path('/uploads/logo');
                    $image->move($destinationPath, $logoname);

                    $exsistData = Option::where('option_name',$key)->first();
                    if ($exsistData){
                        $exsistData->update([
                            'option_value'=> $logoname
                        ]);
                    }
                }
            }else{
                $exsistData = Option::where('option_name',$key)->first();
                if ($exsistData){
                    $exsistData->update([
                        'option_value'=> $input[$key]
                    ]);
                }
            }
        }

        toastr()->success('Settings successfully saved.');
        return redirect()->route('webadmin.settings');
    }

    public function set_password($id){
        $data = [];
        $data['id'] = $id;
        return view('admin.set_password',$data);
    }

    public function update_set_password(Request $request){
        $validatedData = $request->validate([
                            'confirm_password' => 'required',
                            'password' => 'required',
                        ]);

        $input = $request->all();
        $loginCheck = Admin::where('remember_token',$input['id'])->first();

        if ($loginCheck){
            $loginCheck->update([
                'password' => md5($input['password']),
                'remember_token' => ''
            ]);
            toastr()->success('Password successfully set.');
            return redirect()->route('webadmin.index');
        }else{
            toastr()->warning('Token expired');
            return back()->withInput();
        }
    }

}