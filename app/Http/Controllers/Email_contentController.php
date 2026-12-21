<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Email_content;

class Email_contentController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Email_content::query();
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['name', 'key_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['total_count'] = Email_content::count();
        $data['active_count'] = Email_content::where('status',1)->count();
        $data['recently_added'] = Email_content::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        return view('email_content.list',$data);
    }

    public function add(){
        $data = [];
        return view('email_content.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = Email_content::where(
            [
                'name'=> $input['name']
            ])->first();

        if (!$loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['key_name'] = $request->key_name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Email_content::create($saveData);
        
            toastr()->success('Email content added successfully.');
            return redirect()->route('email_content');
        }else{
            toastr()->warning('Email content already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = Email_content::where('id',$request->id)->first();
        return view('email_content.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Email_content::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);
            toastr()->success('Email content updated successfully.');
            return redirect()->route('email_content');
        }else{
            toastr()->warning('Email content already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Email_content::where('id',$id)->delete();
        toastr()->success('Email content deleted successfully.');
        return redirect()->route('email_content');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Email_content::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Email content status change successfully.');
        return redirect()->route('email_content');
    }
    
}
