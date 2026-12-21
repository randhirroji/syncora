<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Technology;
use App\Models\User_technology;

class TechnologyController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Technology::select(['technologies.*','users.title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users', 'users.id', '=', 'technologies.user_id')
                            ->where('technologies.company_id',session()->get('pmz_user_company_id'))
                            ->orderBy('technologies.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'technologies.status', $request);
        $search = $this->applyTableSearch($query, ['technologies.name', 'users.first_name', 'users.last_name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        // dd(session()->get('pmz_user_company_id'));
        foreach ($data['list'] as $key => $value) {
            $value->user_list = User_technology::select(['user_technologies.rate',"users.first_name","users.last_name"])
                                        ->leftJoin('users', 'users.id', '=', 'user_technologies.user_id')
                                        ->where("user_technologies.name",$value->id)
                                        ->get();
            $value->best_rating =  User_technology::where("user_technologies.name",$value->id)->orderBy('user_technologies.rate',"DESC")->first();
        }
        $data['in_use'] = User_technology::select(['technologies.*'])
                                        ->leftJoin('technologies', 'technologies.id', '=', 'user_technologies.name')
                                        ->where("technologies.company_id",session()->get('pmz_user_company_id'))
                                        ->groupBy('technologies.id')
                                        ->count();
        $data['total_count'] = Technology::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Technology::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Technology::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('technology.list',$data);
    }

    public function add(){
        $data = [];
        return view('technology.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Technology::where('name',$request->name)->where('technologies.company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            Technology::create($saveData);
            toastr()->success('Technology added successfully.');
            return redirect()->route('technology');
        }else{
            toastr()->warning('Technology already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Technology::where('id',$request->id)->first();
        return view('technology.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Technology::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Technology updated successfully.');
            return redirect()->route('technology');
        }else{
            toastr()->warning('Technology already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Technology::where('id',$id)->delete();
        toastr()->success('Technology deleted successfully.');
        return redirect()->route('technology');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Technology::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Technology status change successfully.');
        return redirect()->route('technology');
    }

    public function import(Request $request){
        $file = $request->file('csv_file');
        $handle = fopen($file, 'r');

        $header = fgetcsv($handle); // read header row

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            // dd($data);
            Technology::create([
                'name'  => $data['NAME'],
                'status' =>1,
                'company_id'=>$request->company_id
            ]);
        }

        fclose($handle);

        toastr()->success('CSV uploaded successfully.');
        return redirect()->route('technology');
    }
    
}
