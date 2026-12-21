<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use DB;
use App\Models\Lead;
use App\Models\User;
use App\Models\Lead_goal;
use App\Models\Lead_generator;
use App\Models\Lead_processer;
use App\Models\Lead_type;
use App\Models\Country;
use App\Models\State;

class LeadController extends Controller
{

    public function getLeadList($id){
        $company_id = session()->get('pmz_user_company_id');
        $branch_id = session()->get('pmz_user_branch_id');

        $result = Lead::where('lead_type_id',$id)->where('status',1)->where('is_completed',0);
        if($company_id){
            $result = $result->where('company_id',$company_id);
        }
        if($branch_id){
            $result = $result->where('branch_id',$branch_id);
        }
        $result = $result->get();
        return $result;
    }

    public function getStatsList($company_id){
        $result = [];

        $result['leads_converted'] = Lead::where('company_id',$company_id)->where('is_completed',1)->get();
        $result['total_leads'] = Lead::where('company_id',$company_id)->where('is_completed',0)->where('status',1)->get();
        $result['trashed_leads'] = Lead::where('company_id',$company_id)->where('is_completed',0)->where('status',2)->get();

        return $result;
    }

    public function getLeadDeleteStatsList($company_id){
        $result = Lead::where('company_id',$company_id)->where('status',2)->get();

        return $result;
    }

    public function list(){
        $company_id = session()->get('pmz_user_company_id');
        $branch_id = session()->get('pmz_user_branch_id');
        $data = [];
        $data['goal_list'] = Lead_goal::where('status',1);

        $data['user_list'] = User::select(['users.title','users.first_name','users.middle_name','last_name','id','profile_image'])->where('status',1)->where('users.is_update',1)->where('users.is_verified',1);
        $data['freelancer_list'] = [];
        $data['lead_generators'] = Lead_generator::select(['users.first_name','users.last_name','users.id','profile_image','lead_generators.id as lead_generator_id'])->leftJoin('users', 'lead_generators.user_id', '=', 'users.id');
        $data['lead_processers'] = Lead_processer::select(['users.first_name','users.last_name','users.id','profile_image','lead_processers.id as lead_processer_id'])->leftJoin('users', 'lead_processers.user_id', '=', 'users.id');

        if($company_id){
            $data['goal_list'] = $data['goal_list']->where('company_id',$company_id);
            $data['lead_generators'] = $data['lead_generators']->where('lead_generators.company_id',$company_id);
            $data['lead_processers'] = $data['lead_processers']->where('lead_processers.company_id',$company_id);
            $data['user_list'] = $data['user_list']->where('company_id',$company_id);
        }
        if($branch_id){
            $data['goal_list'] = $data['goal_list']->where('branch_id',$branch_id);
            $data['lead_generators'] = $data['lead_generators']->where('lead_generators.branch_id',$branch_id);
            $data['lead_processers'] = $data['lead_processers']->where('lead_processers.branch_id',$branch_id);
            $data['user_list'] = $data['user_list']->where('branch_id',$branch_id);
        }

        $data['goal_list'] = $data['goal_list']->get();
        $data['lead_generators'] = $data['lead_generators']->get();
        $data['lead_processers'] = $data['lead_processers']->get();
        $data['user_list'] = $data['user_list']->get();

        $data['country_list'] = Country::where('status',1)->get();
        $data['lead_type_list'] = Lead_type::where('status',1)->get();

        foreach ($data['lead_type_list'] as $key => $value) {
            $data['lead_type_list'][$key]->list = $this->getLeadList($value->id);
        }
        $data['lead_stats_list'] = $this->getStatsList($company_id);
        $data['lead_delete_stats_list'] = $this->getLeadDeleteStatsList($company_id);
        // dd($data['goal_list']);
        return view('leads.list',$data);
    }

    public function add_goal(Request $request){
        $input = $request->all();
        $company_id = session()->get('pmz_user_company_id');
        $branch_id = session()->get('pmz_user_branch_id');
        // dd($input);
        $goal_id = $request->goal_id;
        $result = [
            "error_code"=>0,
            "message"=>"Successfully"
        ];
        $lead_goal = Lead_goal::where('id',$goal_id)->first();
        if($lead_goal){

            $insertData = [];
            $insertData['goal_title'] = $request->goal_title;
            $insertData['goal_defination'] = $request->goal_defination;
            $insertData['target_audience'] = $request->target_audience;
            $insertData['industry'] = $request->industry;
            $insertData['allocation'] = $request->allocation;
            $insertData['source_to_consider'] = $request->source_to_consider;
            $insertData['no_of_target_lead'] = $request->no_of_target_lead;
            $insertData['start_time'] = $request->start_time;
            $insertData['end_time'] = $request->end_time;
            if ($image = $request->file('goal_icon')){
                $insertData['goal_icon'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/goals');
                $image->move($destinationPath, $insertData['goal_icon']);
            }
            Lead_goal::where('id',$goal_id)->update($insertData);
        }else{
            $insertData = [];
            $insertData['company_id'] = $company_id;
            $insertData['branch_id'] = $branch_id;
            $insertData['goal_title'] = $request->goal_title;
            $insertData['goal_defination'] = $request->goal_defination;
            $insertData['target_audience'] = $request->target_audience;
            $insertData['industry'] = $request->industry;
            $insertData['allocation'] = $request->allocation;
            $insertData['source_to_consider'] = $request->source_to_consider;
            $insertData['no_of_target_lead'] = $request->no_of_target_lead;
            $insertData['start_time'] = $request->start_time;
            $insertData['end_time'] = $request->end_time;

            if ($image = $request->file('goal_icon')){
                $insertData['goal_icon'] = time().'.'.$image->getClientOriginalExtension();


                $destinationPath = public_path('/uploads/goals');
                $image->move($destinationPath, $insertData['goal_icon']);
            }

            Lead_goal::create($insertData);
        }

        $result['data'] = Lead_goal::where('company_id',$company_id)->get();
        echo json_encode($result);
        exit;

    }

    public function add_lead(Request $request){
        $input = $request->all();
        // dd($input);
        $result = [
            "error_code"=>0,
            "message"=>"Successfully"
        ];
        $lead_id = $request->lead_id;


        if ($image = $request->file('lead_icon')){
            $insertData['lead_icon'] = time().'.'.$image->getClientOriginalExtension();


            $destinationPath = public_path('/uploads/leads');
            $image->move($destinationPath, $insertData['lead_icon']);
        }
        $insertData['company_id'] = session()->get('pmz_user_company_id');
        $insertData['branch_id'] = session()->get('pmz_user_branch_id');
        $insertData['client_name'] = $request->client_name;
        $insertData['business_name'] = $request->business_name;
        $insertData['source'] = $request->source;
        $insertData['email'] = $request->email;
        $insertData['phone'] = $request->phone;
        $insertData['address'] = $request->address;
        $insertData['country_id'] = $request->country_id;
        $insertData['state_id'] = $request->state_id;
        $insertData['city'] = $request->city;
        $insertData['zipcode'] = $request->zipcode;
        $insertData['website'] = $request->website;
        $insertData['skype'] = $request->skype;
        $insertData['linkedin'] = $request->linkedin;
        $insertData['twitter'] = $request->twitter;
        $insertData['facebook'] = $request->facebook;
        $insertData['whatsapp'] = $request->whatsapp;
        $insertData['notes'] = $request->notes;
        $insertData['processer_ids'] = $request->lead_processer_id;
        $insertData['goal_id'] = $request->lead_goal_id;

        if($lead_id){
            
        }else{
            
            Lead::create($insertData);
        }
        $result['data'] = $this->getLeadList('initial_communication');
        echo json_encode($result);
        exit;
        // dd($insertData);
        //lead_icon
    }

    public function assign_to_lead_generator_processer(Request $request){
        $result = [
            "error_code"=>1,
            "message"=>"Please send all required fields"
        ];

        $data = $request->all();
        $type = isset($data['type'])?$data['type']:'';
        if(count($data)<= 1 || empty($type)){
            $result = [
                "error_code"=>1,
                "message"=>"Please send all required fields"
            ];
        }else{
            unset($data['type']);
            
            $company_id = session()->get('pmz_user_company_id');

            if($type == 1){
                Lead_generator::where("company_id",$company_id)->delete();
                foreach ($data as $key => $value) {
                    $insertData =[
                        "user_id"=>$value,
                        "company_id"=>$company_id,
                    ];
                    Lead_generator::create($insertData);
                }
                $data = Lead_generator::select(['users.first_name','users.last_name','users.id','profile_image','lead_generators.id as lead_generator_id'])->leftJoin('users', 'lead_generators.user_id', '=', 'users.id')->where('lead_generators.company_id',$company_id)->get();
            }else if($type == 2){
                Lead_processer::where("company_id",$company_id)->delete();
                foreach ($data as $key => $value) {
                    $insertData =[
                        "user_id"=>$value,
                        "company_id"=>$company_id,
                    ];
                    Lead_processer::create($insertData);
                }
                $data = Lead_processer::select(['users.first_name','users.last_name','users.id','profile_image','lead_processers.id as lead_processer_id'])->leftJoin('users', 'lead_processers.user_id', '=', 'users.id')->where('lead_processers.company_id',$company_id)->get();
            }else{
                $data = [];
            }
            $result = [
                "error_code"=>0,
                    "message"=>"Lead generator added successfully",
                "data"=>$data
            ];
        }
        
        echo json_encode($result);
        exit;
    }

    public function lead_follow_up(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];
         if($this->input->post()) {
                $data = $this->input->post();
                $lead_id = isset($data['lead_id'])?$data['lead_id']:'';
                if(empty($lead_id)){
                    $result = [
                        "error_code"=>1,
                        "message"=>"Please send all required fields"
                    ];
                }else{
                    $data = $this->lead_model->getLoadFollowUp($lead_id);
                    $result = [
                        "error_code"=>0,
                        "message"=>"Successfully.",
                        "result"=>$data
                    ];
                }
         }
         echo json_encode($result);
         exit;
    }

    public function add_follow_up(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];
         if($this->input->post()) {
                $data = $this->input->post();
                $insertData['lead_id'] = isset($data['add_follow_up_lead_id'])?$data['add_follow_up_lead_id']:'';
                $insertData['type'] = isset($data['add_follow_up_type'])?$data['add_follow_up_type']:'';
                $insertData['date'] = isset($data['add_follow_up_date'])?$data['add_follow_up_date']:'';
                $insertData['title'] = isset($data['add_follow_up_title'])?$data['add_follow_up_title']:'';
                $insertData['details'] = isset($data['add_follow_up_details'])?$data['add_follow_up_details']:'';
                $insertData['lead_score'] = isset($data['add_follow_up_lead_score'])?$data['add_follow_up_lead_score']:'';
                if(empty($insertData['lead_id'])){
                    $result = [
                        "error_code"=>1,
                        "message"=>"Please send all required fields"
                    ];
                }else{
                    $this->db->insert('lead_follow_ups', $insertData);
                    $data = $this->lead_model->getLoadFollowUp($insertData['lead_id']);
                    $result = [
                        "error_code"=>0,
                        "message"=>"Successfully.",
                        "result"=>$data
                    ];
                }
         }
         echo json_encode($result);
         exit;
    }

    public function get_state_list(Request $request){
        $country_id = $request->country_id;
        if(empty($country_id)){
            $result = [
                "error_code"=>1,
                "message"=>"Please send all required fields"
            ];
        }else{
            $result = State::where('status',1)->where('country_id',$country_id)->get();
            $response = "<option value=''>Select State</option>";
            foreach ($result as $key => $value) {
                $response = $response."<option value='".$value->id."'>".$value->name."</option>";
            }
            $result = [
                "error_code"=>0,
                "message"=>"Successfully.",
                "data"=>$response
            ];
        }

        echo json_encode($result);
        exit;
    }

    public function save_lead_type(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];
         if($this->input->post()) {
                $data = $this->input->post();
                $leader_type_id = isset($data['leader_type_id'])?$data['leader_type_id']:'';
                $lead_type_name = isset($data['lead_type_name'])?$data['lead_type_name']:'';
                if(empty($leader_type_id) || empty($lead_type_name)){
                    $result = [
                        "error_code"=>1,
                        "message"=>"Please send all required fields"
                    ];
                }else{
                    $this->db->where('id', $leader_type_id);
                    $this->db->update('lead_types', ["name"=>$lead_type_name]);
                    $result = [
                        "error_code"=>0,
                        "message"=>"Successfully.",
                    ];
                }
         }
         echo json_encode($result);
         exit;
    }

    public function get_stats_list(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"This is post message"
         ];
         $company_id = session()->get('pmz_user_company_id');

        $data = $this->input->post();
        $insertData['goal_ids'] = isset($data['goal_ids'])?$data['goal_ids']:'';
        $insertData['lead_generator_ids'] = isset($data['lead_generator_ids'])?$data['lead_generator_ids']:'';
        $insertData['lead_processer_ids'] = isset($data['lead_processer_ids'])?$data['lead_processer_ids']:'';
        $insertData['start_date'] = isset($data['start_date'])?$data['start_date']:'';
        $insertData['end_date'] = isset($data['end_date'])?$data['end_date']:'';

        if(0){
            $result = [
                "error_code"=>1,
                "message"=>"Please send all required fields"
            ];
        }else{
            $insertData['company_id'] = $company_id;
            $data = $this->lead_model->getStatsList($insertData);
            $result = [
                "error_code"=>0,
                "message"=>"Successfully.",
                "result"=>$data
            ];
        }
         echo json_encode($result);
         exit;
    }

    public function get_lead_delete_stats_list(Request $request){

        $company_id = session()->get('pmz_user_company_id');


        $data = Lead::where('company_id',$company_id)->where('status',2);

        if($request->goal_ids){
            $request->goal_ids = explode(',', $request->goal_ids);
            $data = $data->whereIn('goal_id',$request->goal_ids);
        }

        if($request->lead_generator_ids){
            $request->lead_generator_ids = explode(',', $request->lead_generator_ids);
            $data = $data->whereIn('lead_generator_id',$request->lead_generator_ids);
        }

        if($request->lead_processer_ids){
            $request->lead_processer_ids = explode(',', $request->lead_processer_ids);
            $data = $data->whereIn('processer_ids',$request->lead_processer_ids);
        }

        if($request->start_date){
            $data = $data->where('created_at','>=',$request->start_date);
        }

        if($request->end_date){
            $data = $data->where('created_at','<=',$request->end_date);
        }

        $data = $data->get();

        $result = [
                "error_code"=>0,
                "message"=>"Successfully.",
                "result"=>$data
            ];
        echo json_encode($result);
        exit;
    }

    public function delete_goal(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];

        $goal_id = $request->goal_id;
        if(empty($goal_id)){
            $result = [
                "error_code"=>1,
                "message"=>"Please send all required fields"
            ];
        }else{
            $company_id = session()->get('pmz_user_company_id');
            Lead_goal::where('id',$goal_id)->where("company_id",$company_id)->delete();

            $data = Lead_goal::where('company_id',$company_id)->get();;
            $result = [
                "error_code"=>0,
                "message"=>"Successfully.",
                "result"=>$data
            ];
        }
         echo json_encode($result);
         exit;
    }

    public function delete_lead(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];

        $lead_id = $request->lead_id;
        if(empty($lead_id)){
            $result = [
                "error_code"=>1,
                "message"=>"Please send all required fields"
            ];
        }else{
            $lead_id = explode('itm-',$lead_id);
            $lead_id = $lead_id[1];
            $company_id = session()->get('pmz_user_company_id');
            Lead::where('id',$lead_id)->where("company_id",$company_id)->update(["status"=>2]);

            // $data = Lead::where('company_id',$company_id)->get();;
            $result = [
                "error_code"=>0,
                "message"=>"Successfully."
            ];
        }
         echo json_encode($result);
         exit;
    }

    public function select_goal(Request $request){
        $result = [
             "error_code"=>1,
             "message"=>"Please send all required fields"
         ];
         if($this->input->post()) {
                $data = $this->input->post();
                $goal_id = isset($data['goal_id'])?$data['goal_id']:'';
                if(empty($goal_id)){
                    $result = [
                        "error_code"=>1,
                        "message"=>"Please send all required fields"
                    ];
                }else{
                    $company_id = session()->get('pmz_user_company_id');

                    $this->db->where('company_id', $company_id);
                    $this->db->update('lead_goals', ["is_goal_selected"=>0]);

                    $this->db->where('id', $goal_id);
                    $this->db->update('lead_goals', ["is_goal_selected"=>1]);
                    $result = [
                        "error_code"=>0,
                        "message"=>"Successfully.",
                        "result"=>$this->lead_model->getGoalList($company_id)
                    ];
                }
         }
         echo json_encode($result);
         exit;
        
    }
    
    
}
