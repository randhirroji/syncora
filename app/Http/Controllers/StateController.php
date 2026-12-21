<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Country;
use App\Models\State;

class StateController extends Controller
{

    public function list(Request $request){
        $data = [];
        $search = trim((string) $request->search);
        $perPage = in_array((int) $request->per_page, [10, 25, 50, 100], true) ? (int) $request->per_page : 10;

        $query = State::select(["states.*","countries.name as country_name"])
            ->leftJoin('countries', 'states.country_id', '=', 'countries.id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('states.name', 'like', '%' . $search . '%')
                  ->orWhere('countries.name', 'like', '%' . $search . '%');
            });
        }

        $data['list'] = $query->orderBy('states.id', 'ASC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = State::count();
        $data['active_count'] = State::where('status',1)->count();
        $data['recently_added'] = State::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('state.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('state.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = State::where(
            [
                'name'=> $input['name']
            ])->first();

        if (!$loginCheck){
            $saveData = [];
            $saveData['name'] = $input['name'];
            $saveData['country_id'] = $input['country_id'];
            $saveData['status'] = $input['status'];

            State::create($saveData);
        
            toastr()->success('State added successfully.');
            return redirect()->route('state');
        }else{
            toastr()->warning('State already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = State::select(["states.*","countries.name as country_name"])->leftJoin('countries', 'states.country_id', '=', 'countries.id')->where('states.id',$request->id)->first();
        $data['country_list'] = Country::where('status',1)->get();
        return view('state.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = State::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['name'] = $input['name'];
            $saveData['country_id'] = $input['country_id'];
            $saveData['status'] = $input['status'];
            
            $loginCheck->update($saveData);
            toastr()->success('State updated successfully.');
            return redirect()->route('state');
        }else{
            toastr()->warning('State already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        State::where('id',$id)->delete();
        toastr()->success('State deleted successfully.');
        return redirect()->route('state');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = State::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('State status change successfully.');
        return redirect()->route('state');
    }
    
    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            State::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'status' =>1
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('state');
    }

}
