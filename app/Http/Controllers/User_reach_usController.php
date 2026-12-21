<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_reach_us;

class User_reach_usController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = User_reach_us::query();
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['email', 'phone', 'message'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = User_reach_us::count();
        $data['active_count'] = User_reach_us::where('status',1)->count();
        $data['recently_added'] = User_reach_us::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('reach_us.list',$data);
    }

    public function add(){
        $data = [];
        return view('reach_us.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'email' => 'required'
                        ]);
        // $loginCheck = User_reach_us::where('name',$request->name)->first();

        if (1){

            $saveData = [];
            $saveData['email'] = $request->email;
            $saveData['phone'] = $request->phone;
            $saveData['message'] = $request->message;

            User_reach_us::create($saveData);
        
            toastr()->success('Reach us added successfully.');
            return redirect()->route('user_reach_us');
        }else{
            toastr()->warning('Reach us already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_reach_us::where('id',$request->id)->first();
        return view('reach_us.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'email' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_reach_us::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['email'] = $request->email;
            $saveData['phone'] = $request->phone;
            $saveData['message'] = $request->message;

            $loginCheck->update($saveData);
            toastr()->success('Reach us updated successfully.');
            return redirect()->route('user_reach_us');
        }else{
            toastr()->warning('Reach us already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_reach_us::where('id',$id)->delete();
        toastr()->success('Reach us deleted successfully.');
        return redirect()->route('user_reach_us');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_reach_us::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Reach us status change successfully.');
        return redirect()->route('user_reach_us');
    }
    
}
