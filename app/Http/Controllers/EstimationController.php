<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Estimation;
use App\Models\Estimation_module;
use App\Models\Estimation_type;
use App\Models\Estimation_feature_hour;
use App\Models\Estimation_feature;

class EstimationController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Estimation::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('estimation.list',$data);
    }

    public function add(){
        $data = [];
        $data['estimation_type_list'] = Estimation_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('estimation.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Estimation::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){
            $estimation_type = $request->estimation_type;
            $estimation_types = "";

            foreach($estimation_type as $value) {
                if($estimation_types == ""){
                    $estimation_types = $value;
                }else{
                    $estimation_types = $estimation_types .','.$value;
                }
            }

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['testing'] = $request->testing;
            $saveData['estimation_type'] = $estimation_types;
            $saveData['status'] = $request->status;

            Estimation::create($saveData);
        
            toastr()->success('Estimation added successfully.');
            return redirect()->route('estimation');
        }else{
            toastr()->warning('Estimation already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['estimation_type_list'] = Estimation_type::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['details'] = Estimation::where('id',$request->id)->first();
        if($data['details'] && $data['details']->estimation_type){
            $selectedIds = explode(',', $data['details']->estimation_type);
            $names = Estimation_type::whereIn('id', $selectedIds)->pluck('name')->toArray();
            $data['details']->estimation_type_name = implode(', ', $names);
        }
        return view('estimation.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Estimation::where('id',$request->id)->first();

        if ($loginCheck){
            $estimation_type = $request->estimation_type;
            $estimation_types = "";

            foreach($estimation_type as $value) {
                if($estimation_types == ""){
                    $estimation_types = $value;
                }else{
                    $estimation_types = $estimation_types .','.$value;
                }
            }

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['testing'] = $request->testing;
            $saveData['estimation_type'] = $estimation_types;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Estimation updated successfully.');
            return redirect()->route('estimation');
        }else{
            toastr()->warning('Estimation already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Estimation::where('id',$id)->delete();
        toastr()->success('Estimation deleted successfully.');
        return redirect()->route('estimation');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Estimation::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Estimation status change successfully.');
        return redirect()->route('estimation');
    }

    public function view(Request $request){
        $data = [];
        $data['estimation_id'] = $request->id;
        $data['details'] = Estimation::where('id',$request->id)->first();


        $data['estimation_module'] = Estimation_module::where('estimation_id',$data['estimation_id'])->get();
        $data['estimation_feature'] = Estimation_feature::where('estimation_id',$data['estimation_id'])->get();

        foreach($data['estimation_feature'] as $key=>$value){
            $data['estimation_feature'][$key]->hours = Estimation_feature_hour::where('estimation_feature_id',$value->id)->get();
        }

        $estimation_type = explode(',',$data['details']->estimation_type);

        $data['estimation_type'] = Estimation_type::whereIn('id',$estimation_type)->get();


        return view('estimation.view',$data);
    }

    public function module_save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Estimation_module::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['estimation_id'] = $request->estimation_id;
            $saveData['name'] = $request->title;
            $saveData['description'] = $request->description;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('Estimation module updated successfully.');
        }else{

            $saveData = [];
            $saveData['estimation_id'] = $request->estimation_id;
            $saveData['name'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['status'] = 1;
            Estimation_module::create($saveData);

            toastr()->success('Estimation module added successfully.');
        }
        return back()->withInput();
    }

    public function feature_save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Estimation_feature::where('id',$request->estimation_feature_id)->first();
        if($project_version){

            $saveData = [];
            $saveData['estimation_id'] = $request->estimation_id;
            $saveData['estimation_module_id'] = $request->estimation_module_id;
            $saveData['name'] = $request->name;
            // dd($saveData);
            $project_version->update($saveData);

            $estimation_type = $request->estimation_type;
            Estimation_feature_hour::where('estimation_feature_id',$request->estimation_feature_id)->delete();
            $insertData = [];
            $insertData['estimation_feature_id'] = $request->estimation_feature_id;
            foreach($estimation_type as $key => $value){
                $insertData['estimation_type_id'] = $key;
                $insertData['hours'] = $value;

                Estimation_feature_hour::create($insertData);
            }

            toastr()->success('Estimation feature updated successfully.');
        }else{

            $saveData = [];

            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['estimation_id'] = $request->estimation_id;
            $saveData['estimation_module_id'] = $request->estimation_module_id;
            $saveData['name'] = $request->name;
            $saveData['status'] = 1;
            $estimation_feature = Estimation_feature::create($saveData);

            $estimation_type = $request->estimation_type;
            Estimation_feature_hour::where('estimation_feature_id',$estimation_feature->id)->delete();
            $insertData = [];
            $insertData['estimation_feature_id'] = $estimation_feature->id;
            foreach($estimation_type as $key => $value){
                $insertData['estimation_type_id'] = $key;
                $insertData['hours'] = $value;

                Estimation_feature_hour::create($insertData);
            }

            toastr()->success('Estimation feature added successfully.');
        }
        return back()->withInput();
    }


    public function download(Request $request){

        $estimation_id = $request->id;

        $details = Estimation::where('id',$estimation_id)->first();
        if(!$details){
            toastr()->error('Estimation not found.');
            return redirect()->route('estimation');
        }

        $estimation_modules = Estimation_module::where('estimation_id',$estimation_id)->get();
        $estimation_type_ids = array_filter(explode(',', (string)$details->estimation_type));
        $estimation_types = !empty($estimation_type_ids)
            ? Estimation_type::whereIn('id', $estimation_type_ids)->get()
            : collect();

        $features = Estimation_feature::where('estimation_id', $estimation_id)->get();
        $hoursByFeature = Estimation_feature_hour::whereIn('estimation_feature_id', $features->pluck('id'))
            ->get()
            ->groupBy('estimation_feature_id');

        $fileName = 'estimation_' . $estimation_id . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Estimation Name', 'Module', 'Module Description', 'Feature'];
        foreach ($estimation_types as $type) {
            $columns[] = $type->name . ' (Hours)';
        }
        $columns[] = 'Total Hours';

        $callback = function () use ($details, $estimation_modules, $estimation_types, $features, $hoursByFeature, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $modulesById = $estimation_modules->keyBy('id');

            if ($features->count() > 0) {
                foreach ($features as $feature) {
                    $module = $modulesById->get($feature->estimation_module_id);
                    $moduleName = $module ? $module->name : '';
                    $moduleDesc = $module ? trim(strip_tags((string)$module->description)) : '';

                    $row = [$details->name, $moduleName, $moduleDesc, $feature->name];
                    $featureHours = $hoursByFeature->get($feature->id, collect())->keyBy('estimation_type_id');
                    $total = 0;

                    foreach ($estimation_types as $type) {
                        $h = isset($featureHours[$type->id]) ? (float)$featureHours[$type->id]->hours : 0;
                        $row[] = $h;
                        $total += $h;
                    }
                    $row[] = $total;
                    fputcsv($file, $row);
                }
            } elseif ($estimation_modules->count() > 0) {
                foreach ($estimation_modules as $module) {
                    $row = [$details->name, $module->name, trim(strip_tags((string)$module->description)), ''];
                    foreach ($estimation_types as $type) {
                        $row[] = 0;
                    }
                    $row[] = 0;
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    }
}
