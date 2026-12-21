<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Service;
use App\Models\Service_type;
use App\Models\Project;
use App\Models\Hosting;

class ServiceController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $serviceTypeId = trim((string) $request->service_type_id);

        $data['service_type_id'] = $serviceTypeId;
        $data['service_type_list'] = Service_type::where('status', 1)->orderBy('name', 'ASC')->get();

        $query = Service::select(['services.*', 'service_types.name as service_type_name'])
            ->leftJoin('service_types', 'service_types.id', '=', 'services.service_type_id')
            ->where('services.company_id', $companyId);

        if ($serviceTypeId !== '') {
            $query->where('services.service_type_id', $serviceTypeId);
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('services.status', 1)->count();
        $data['recently_added'] = (clone $query)->whereMonth('services.created_at', date('m'))->whereYear('services.created_at', date('Y'))->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'services.status', $request);
        $search = $this->applyTableSearch($query, ['services.name', 'services.description', 'service_types.name'], $request);
        $data['list'] = $query->orderBy('services.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('service.list',$data);
    }

    public function dashboard(){
        $data = [];
        $data['list'] = Service::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        foreach($data['list'] as $key=>$value){

        	$service_type = Service_type::where('id',$value->service_type_id)->first();
        	$data['list'][$key]->list = [];
        	if($service_type->key_name == "project"){
        		if($service_type->other_name == "project"){
        			$data['list'][$key]->list = Project::select(['projects.id','projects.project_name as name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')->where('projects.company_id',session()->get('pmz_user_company_id'))->where('project_type','Project')->where('projects.status',1)->get();
        		}else if($service_type->other_name == "product"){
        			$data['list'][$key]->list = Project::select(['projects.id','projects.project_name as name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')->where('projects.company_id',session()->get('pmz_user_company_id'))->where('project_type','Product')->where('projects.status',1)->get();
        		}else{
        			$data['list'][$key]->list = Project::select(['projects.id','projects.project_name as name','projects.project_icon','products.name as product_name','projects.project_type'])
                                ->leftJoin('products', 'products.id', '=', 'projects.product_id')->where('projects.company_id',session()->get('pmz_user_company_id'))->where('projects.status',1)->get();
        		}
        	}else if($service_type->key_name == "hosting"){
        		$data['list'][$key]->list = Hosting::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();;

        	// }else if($service_type->key_name == ""){
        		
        	}

        	
        }
        return view('service.dashboard',$data);
    }

    public function add(){
        $data = [];
        $data['service_type_list'] = Service_type::where('status',1)->get();
        return view('service.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Service::where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['service_type_id'] = $request->service_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Service::create($saveData);
            toastr()->success('Service added successfully.');
            return redirect()->route('service');
        }else{
            toastr()->warning('Service already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Service::where('id',$request->id)->first();
        if($data['details']){
            $st = Service_type::where('id', $data['details']->service_type_id)->first();
            $data['details']->service_type_name = ($st) ? $st->name : '';
        }
        $data['service_type_list'] = Service_type::where('status',1)->get();
        return view('service.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Service::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['service_type_id'] = $request->service_type_id;
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Service updated successfully.');
            return redirect()->route('service');
        }else{
            toastr()->warning('Service already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Service::where('id',$id)->delete();
        toastr()->success('Service deleted successfully.');
        return redirect()->route('service');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Service::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Service status change successfully.');
        return redirect()->route('service');
    }
    
}
