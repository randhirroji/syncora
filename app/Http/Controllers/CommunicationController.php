<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

use App\Models\Communication;
use App\Models\Communication_type;
use App\Models\Project;

class CommunicationController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $query = Communication::select(['communications.*','projects.project_name','projects.project_type','products.name as product_name','communication_types.name as communication_type_name'])
                                ->leftJoin('communication_types', 'communication_types.id', '=', 'communications.communication_type_id')
                                ->leftJoin('projects', 'projects.id', '=', 'communications.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('communications.company_id', $companyId)
                                ->orderBy('communications.created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'communications.status', $request);
        $search = $this->applyTableSearch($query, ['projects.project_name', 'products.name', 'communication_types.name', 'communications.date', 'communications.description'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Communication::where('company_id', $companyId)->count();
        $data['active_count'] = Communication::where('company_id', $companyId)->where('status',1)->count();
        $data['recently_added'] = Communication::where('company_id', $companyId)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('communication.list',$data);
    }

    public function add(){
        $data = [];
        $data['communication_type_list'] = Communication_type::where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC')->get();
        return view('communication.add',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $validatedData = $request->validate([
                            'project_id' => 'required'
                        ]);
        // $loginCheck = Client::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_id'] = $request->project_id;
            $saveData['date'] = $request->date;
            $saveData['flag'] = $request->flag;
            $saveData['description'] = $request->description;
            $saveData['communication_type_id'] = $request->communication_type_id;
            $saveData['status'] = $request->status;

            $client = Communication::create($saveData);
        
            toastr()->success('Communication added successfully.');
            return redirect()->route('communication');
        }else{
            toastr()->warning('Communication already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['communication_type_list'] = Communication_type::where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('is_completed',0)
                            ->orderBy('projects.id','DESC')->get();
        $data['details'] = Communication::select(['communications.*','projects.project_name','projects.project_type','products.name as product_name','communication_types.name as communication_type_name'])
                                ->leftJoin('communication_types', 'communication_types.id', '=', 'communications.communication_type_id')
                                ->leftJoin('projects', 'projects.id', '=', 'communications.project_id')
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                                ->where('communications.id',$request->id)->first();

        return view('communication.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'project_id' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Communication::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['project_id'] = $request->project_id;
            $saveData['date'] = $request->date;
            $saveData['flag'] = $request->flag;
            $saveData['description'] = $request->description;
            $saveData['communication_type_id'] = $request->communication_type_id;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Communication updated successfully.');
            return redirect()->route('communication');
        }else{
            toastr()->warning('Communication already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Communication::where('id',$id)->delete();
        toastr()->success('Communication deleted successfully.');
        return redirect()->route('communication');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Communication::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Communication status change successfully.');
        return redirect()->route('communication');
    }
    
}
