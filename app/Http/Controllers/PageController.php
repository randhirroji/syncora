<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Hotel;
use App\Models\Page;

class PageController extends Controller
{

    public function list(){
        $data = [];
        $data['list'] = Page::get();
        return view('admin.page.list',$data);
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Page::where(
            [
                'id'=> $input['id']
            ])->first();
        $data['hotel_list'] = Hotel::where('status',1)->get();
        return view('admin.page.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required',
                            'description' => 'required'
                        ]);
        $input = $request->all();
        $loginCheck = Page::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $insertData = [];
            $insertData['title'] = $request->title;
            $insertData['description'] = $request->description;
            $loginCheck->update($insertData);
            toastr()->success('Page updated successfully.');
            return redirect()->route('admin.page');
        }else{
            toastr()->warning('Page already exist');
            return back()->withInput();
        }
    }
    
}
