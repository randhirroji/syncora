<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;


use App\Models\Goal;
use App\Models\Sub_goal;
use App\Models\Branch_role;
use App\Models\Work_sector;
use App\Models\User_asset_type;
use App\Models\Technology;
use App\Models\Vendor_type;
use App\Models\Company_role;
use App\Models\Holiday_master;
use App\Models\Business_document_category;
use App\Models\User_type;
use App\Models\Role_responsibility;
use App\Models\Deployment_target;


class ApiController extends Controller
{
    
    public function goal_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->goal_name;
        $insertData['financial_year_id'] = $request->financial_year_id;
        $insertData['start_date'] = $request->goal_start_date;
        $insertData['end_date'] = $request->goal_end_date;
        $insertData['description'] = $request->goal_description;
        $insertData['company_id'] = $request->company_id;
        $insertData['status'] = 1;

        $loginCheck = Goal::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Goal::create($insertData);

            $response['data'] = Goal::where('status',1)->where('company_id',$insertData['company_id'])->where('financial_year_id',$insertData['financial_year_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Goal already exist.";
        }

        echo json_encode($response);
    }
    
    public function sub_goal_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->sub_goal_name;
        $insertData['description'] = $request->sub_goal_description;
        $insertData['start_date'] = $request->sub_goal_start_date;
        $insertData['end_date'] = $request->sub_goal_end_date;
        $insertData['company_id'] = $request->company_id;
        $insertData['goal_id'] = $request->goal_id;
        $insertData['financial_year_id'] = $request->financial_year_id;
        $insertData['status'] = 1;

        $loginCheck = Sub_goal::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Sub_goal::create($insertData);

            $response['data'] = Sub_goal::where('status',1)->where('company_id',$insertData['company_id'])->where('goal_id',$insertData['goal_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Sub goal already exist.";
        }

        echo json_encode($response);
    }
    
    public function vendor_type_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['type_name'] = $request->goal_name;
        $insertData['type_description'] = $request->goal_description;
        $insertData['company_id'] = $request->company_id;
        $insertData['user_id'] = $request->user_id;
        $insertData['status'] = 1;

        $loginCheck = Vendor_type::where('type_name',$insertData['type_name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Vendor_type::create($insertData);

            $response['data'] = Vendor_type::where('status',1)->where('company_id',$insertData['company_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Vendor type already exist.";
        }

        echo json_encode($response);
    }
    
    public function technology_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->goal_name;
        $insertData['description'] = $request->goal_description;
        $insertData['company_id'] = $request->company_id;
        $insertData['user_id'] = $request->user_id;
        $insertData['status'] = 1;

        $loginCheck = Technology::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Technology::create($insertData);

            $response['data'] = Technology::where('status',1)->where('company_id',$insertData['company_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Technology already exist.";
        }

        echo json_encode($response);
    }
    
    public function user_asset_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->goal_name;
        $insertData['description'] = $request->goal_description;
        $insertData['company_id'] = $request->company_id;
        $insertData['user_id'] = $request->user_id;
        $insertData['status'] = 1;

        $loginCheck = User_asset_type::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = User_asset_type::create($insertData);

            $response['data'] = User_asset_type::where('status',1)->where('company_id',$insertData['company_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "User asset type already exist.";
        }

        echo json_encode($response);
    }

    public function work_sector_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->name;
        $insertData['company_id'] = $request->company_id;
        $insertData['status'] = 1;

        $loginCheck = Work_sector::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Work_sector::create($insertData);

            $response['data'] = Work_sector::where('status',1)->where('company_id',$insertData['company_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Work sector already exist.";
        }

        echo json_encode($response);
    }

    public function user_type_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->name;
        $insertData['company_id'] = $request->company_id;
        $insertData['status'] = 1;

        $loginCheck = User_type::where('name',$insertData['name'])->where('company_id',$insertData['company_id'])->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = User_type::create($insertData);

            $response['data'] = User_type::where('status',1)->where('company_id',$insertData['company_id'])->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "User type already exist.";
        }

        echo json_encode($response);
    }

    public function branch_role_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['name'] = $request->name;
        $insertData['company_id'] = $request->company_id;
        $insertData['status'] = 1;

        $loginCheck = Company_role::where('name',$insertData['name'])->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Company_role::create($insertData);

            $response['data'] = Company_role::where('status',1)
                ->where(function ($query) {
                    $query->where('company_id', session()->get('pmz_user_company_id'))
                          ->orWhere('company_id', NULL);
                })
                ->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Branch persons role already exist.";
        }

        echo json_encode($response);
    }

    public function business_document_category_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $name = trim((string)$request->name);
        if($name === ''){
            $response['status'] = 201;
            $response['message'] = "Category name is required.";
            return response(json_encode($response), 200);
        }

        $companyId = $request->company_id ?: session()->get('pmz_user_company_id');
        $companyId = $companyId ? $companyId : null;

        $insertData = [];
        $insertData['name'] = $name;
        $insertData['company_id'] = $companyId;
        $insertData['status'] = 1;

        $loginCheck = Business_document_category::where('name',$insertData['name'])->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)
                          ->orWhereNull('company_id');
                })->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Business_document_category::create($insertData);

            $response['data'] = Business_document_category::where('status',1)
                ->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)
                          ->orWhereNull('company_id');
                })
                ->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Category already exist.";
        }

        return response(json_encode($response), 200);
    }

    public function master_holiday_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $insertData = [];
        $insertData['country_id'] = $request->goal_country_id;
        $insertData['name'] = $request->goal_name;
        $insertData['description'] = $request->goal_description;
        $insertData['company_id'] = $request->company_id;
        $insertData['status'] = 1;

        $loginCheck = Holiday_master::where('name',$insertData['name'])
                        ->where(function ($query) use ($insertData) {
                            $query->where('company_id', $insertData['company_id'])
                                  ->orWhereNull('company_id');
                        })->first();

        if(!$loginCheck){
            $response['status'] = 200;
            $response['latest_data'] = Holiday_master::create($insertData);

            $response['data'] = Holiday_master::where('status',1)
                            ->where(function ($query) use ($insertData) {
                                $query->where('company_id', $insertData['company_id'])
                                      ->orWhereNull('company_id');
                            })->get();

        }else{
            $response['status'] = 201;
            $response['message'] = "Master holiday already exist.";
        }

        echo json_encode($response);
    }

    public function role_responsibility_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $companyId = $request->company_id ?: session()->get('pmz_user_company_id');
        $roleTypeId = (int) $request->user_role_type_id;
        $name = trim((string) $request->name);

        if (!$roleTypeId || $name === '') {
            $response['status'] = 201;
            $response['message'] = "Role Category and Responsibility name are required.";
            return response(json_encode($response), 200);
        }

        $loginCheck = Role_responsibility::where('name', $name)
            ->where('user_role_type_id', $roleTypeId)
            ->where('company_id', $companyId)
            ->first();

        if (!$loginCheck) {
            $insertData = [
                'company_id' => $companyId,
                'user_role_type_id' => $roleTypeId,
                'name' => $name,
                'description' => $request->description,
                'status' => 1,
            ];
            $response['status'] = 200;
            $response['latest_data'] = Role_responsibility::create($insertData);

            $selectedTypeIds = array_values(array_filter(array_map('intval', explode(',', (string) $request->selected_user_role_type_ids))));
            if (empty($selectedTypeIds)) {
                $selectedTypeIds = [$roleTypeId];
            }

            $response['data'] = Role_responsibility::where('status', 1)
                ->whereIn('user_role_type_id', $selectedTypeIds)
                ->where(function ($q) use ($companyId) {
                    $q->where('company_id', $companyId)
                      ->orWhereNull('company_id');
                })
                ->get();
        } else {
            $response['status'] = 201;
            $response['message'] = "Responsibility already exist.";
        }

        return response(json_encode($response), 200);
    }

    public function deployment_target_add(Request $request){
        $response = [];
        $response['status'] = 200;
        $response['message'] = "";
        $response['latest_data'] = [];
        $response['data'] = [];

        $companyId = $request->company_id ?: session()->get('pmz_user_company_id');
        $name = trim((string) $request->name);

        if ($name === '') {
            $response['status'] = 201;
            $response['message'] = "Deployment target name is required.";
            return response(json_encode($response), 200);
        }

        $loginCheck = Deployment_target::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if (!$loginCheck) {
            $insertData = [
                'company_id' => $companyId,
                'name' => $name,
                'status' => 1,
            ];
            $response['status'] = 200;
            $response['latest_data'] = Deployment_target::create($insertData);
            $response['data'] = Deployment_target::where('status', 1)
                ->where('company_id', $companyId)
                ->get();
        } else {
            $response['status'] = 201;
            $response['message'] = "Deployment target already exist.";
        }

        return response(json_encode($response), 200);
    }
}
