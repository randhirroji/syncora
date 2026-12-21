<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User_expense;

class User_expenseController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = User_expense::where('user_id',session()->get('pmz_user_id'));
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['title', 'price', 'date', 'description'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = User_expense::where('user_id',session()->get('pmz_user_id'))->count();
        $data['active_count'] = User_expense::where('user_id',session()->get('pmz_user_id'))->where('status',1)->count();
        $data['recently_added'] = User_expense::where('user_id',session()->get('pmz_user_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('user_expense.list',$data);
    }

    public function add(){
        $data = [];
        return view('user_expense.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required',
                            'price' => 'nullable|numeric|min:0'
                        ]);
        // $loginCheck = User_expense::where('name',$request->name)->first();

        if (1){

            $saveData = [];
            $saveData['user_id'] = session()->get('pmz_user_id');
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['price'] = $request->price;
            $saveData['date'] = $request->date;
            $saveData['description'] = $request->description;

            User_expense::create($saveData);
        
            toastr()->success('Expense added successfully.');
            return redirect()->route('user_expense');
        }else{
            toastr()->warning('Expense already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = User_expense::where('id',$request->id)->first();
        return view('user_expense.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = User_expense::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['price'] = $request->price;
            $saveData['date'] = $request->date;
            $saveData['description'] = $request->description;

            $loginCheck->update($saveData);
            toastr()->success('Expense updated successfully.');
            return redirect()->route('user_expense');
        }else{
            toastr()->warning('Expense already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        User_expense::where('id',$id)->delete();
        toastr()->success('Expense deleted successfully.');
        return redirect()->route('user_expense');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = User_expense::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Expense status change successfully.');
        return redirect()->route('user_expense');
    }
    
}
