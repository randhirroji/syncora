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
use App\Models\City;

class CityController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = City::select(["cities.*","countries.name as country_name","states.name as state_name"])->leftJoin('states', 'states.id', '=', 'cities.state_id')->leftJoin('countries', 'states.country_id', '=', 'countries.id');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['cities.name', 'states.name', 'countries.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['total_count'] = City::count();
        $data['active_count'] = City::where('status',1)->count();
        $data['recently_added'] = City::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('city.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['state_list'] = [];
        return view('city.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required',
                            'state_id' => 'required'
                        ]);

        $input = $request->all();
        //dd($input);
        $loginCheck = City::where(
            [
                'name'=> $input['name']
            ])->first();

        if (!$loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['state_id'] = $request->state_id;
            $saveData['status'] = $request->status;

            City::create($saveData);
        
            toastr()->success('City added successfully.');
            return redirect()->route('city');
        }else{
            toastr()->warning('City already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $input = $request->all();
        $data = [];
        $data['details'] = City::select(["cities.*","countries.name as country_name","states.name as state_name"])->leftJoin('states', 'states.id', '=', 'cities.state_id')->leftJoin('countries', 'states.country_id', '=', 'countries.id')->where('cities.id',$request->id)->first();
        // dd($data['details']);
        $data['country_list'] = Country::where('status',1)->get();
        $data['state_list'] = State::where('status',1)->where('country_id',$data['details']->country_id)->get();
        return view('city.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required',
                            'state_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = City::where(
            [
                'id'=> $input['id']
            ])->first();

        if ($loginCheck){
            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['country_id'] = $request->country_id;
            $saveData['state_id'] = $request->state_id;
            $saveData['status'] = $request->status;
            
            $loginCheck->update($saveData);
            toastr()->success('City updated successfully.');
            return redirect()->route('city');
        }else{
            toastr()->warning('City already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        City::where('id',$id)->delete();
        toastr()->success('City deleted successfully.');
        return redirect()->route('city');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = City::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('City status change successfully.');
        return redirect()->route('city');
    }
    
    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            City::create([
                'name'  => $data['NAME'],
                'country_id'  => $data['COUNTRY ID'],
                'state_id'  => $data['STATE ID'],
                'status' =>1
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('city');
    }
    
}
