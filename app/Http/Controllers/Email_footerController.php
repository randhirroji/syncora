<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Email_footer;

class Email_footerController extends Controller
{

    public function list(){
        $data = [];
        $data['details'] = Email_footer::first();
        return view('email_footer.edit',$data);
    }

    public function update(Request $request){
        $loginCheck = Email_footer::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];

            if ($image = $request->file('logo')){
                $saveData['logo'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/email_content/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['logo']);


                $destinationPath = public_path('/uploads/email_content');
                $image->move($destinationPath, $saveData['logo']);

                if($loginCheck->logo){
                    if (file_exists(public_path('uploads/email_content/'.$loginCheck->logo))) {
                        unlink(public_path('uploads/email_content/'.$loginCheck->logo));
                    }
                    if (file_exists(public_path('uploads/email_content/thumbnail/'.$loginCheck->logo))) {
                        unlink(public_path('uploads/email_content/thumbnail/'.$loginCheck->logo));
                    }
                }
            }

            $saveData['email'] = $request->email;
            $saveData['phone_number'] = $request->phone_number;
            $saveData['address'] = $request->address;
            $saveData['facebook'] = $request->facebook;
            $saveData['facebook_link'] = $request->facebook_link;
            $saveData['linkedin'] = $request->linkedin;
            $saveData['linkedin_link'] = $request->linkedin_link;
            $saveData['twitter'] = $request->twitter;
            $saveData['twitter_link'] = $request->twitter_link;
            $saveData['footer_header'] = $request->footer_header;
            $saveData['footer_body'] = $request->footer_body;
            // dd($saveData);
            $loginCheck->update($saveData);

            toastr()->success('Email footer updated successfully.');
            return redirect()->route('email_footer');
        }else{
            toastr()->warning('Email footer already exist');
            return back()->withInput();
        }
    }
    
}
