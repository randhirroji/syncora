<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Rnd;
use App\Models\Rnd_keyword;
use App\Models\Rnd_log;
use App\Models\Project;
use App\Models\Rnd_user;
use App\Models\User;
use App\Models\Project_user;

class RndController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Rnd::where('company_id',session()->get('pmz_user_company_id'))->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['project_type', 'title'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();

        foreach($data['list'] as $key=>$value){
            $value->users = Rnd_user::select(['users.id','users.first_name','users.last_name','users.profile_image'])->leftJoin('users', 'rnd_users.user_id', '=', 'users.id')->where('rnd_id',$value->id)->get();
        }
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['freelancer_user'] = [];
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('rnd.list',$data);
    }

    public function add(){
        $data = [];
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Project')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['product_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Product')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();

        $data['rnd_keyword_list'] = Rnd_keyword::where('status',1)
                                    ->where('company_id',session()->get('pmz_user_company_id'))
                                    ->get();
        return view('rnd.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'project_type' => 'required'
                        ]);
        $loginCheck = Rnd::where('title',$request->title)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (!$loginCheck){
            $keyword = $request->keyword;
            $keywords = "";

            foreach($keyword as $value) {
                if($keywords == ""){
                    $keywords = $value;
                }else{
                    $keywords = $keywords .','.$value;
                }
            } 

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_type'] = $request->project_type;
            $saveData['project_id'] = $request->project_id;
            $saveData['product_id'] = $request->product_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['keyword'] = $keywords;
            $saveData['status'] = $request->status;

            Rnd::create($saveData);
        
            toastr()->success('Rnd added successfully.');
            return redirect()->route('rnd');
        }else{
            toastr()->warning('Rnd already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Rnd::where('id',$request->id)->first();
        if($data['details']){
            $p = Project::where('id', $data['details']->project_id)->first();
            $data['details']->project_name = ($p) ? $p->project_name : '';

            $prod = Project::where('id', $data['details']->product_id)->first();
            if($prod){
                $data['details']->product_name = ($prod->project_type == 'Project') ? $prod->project_name : $prod->product_name;
            }else{
                $data['details']->product_name = '';
            }

            if($data['details']->keyword){
                $kw_ids = explode(',', $data['details']->keyword);
                $kw_names = Rnd_keyword::whereIn('id', $kw_ids)->pluck('name')->toArray();
                $data['details']->keyword_names = implode(', ', $kw_names);
            }else{
                $data['details']->keyword_names = '';
            }
        }
        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Project')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        $data['product_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.project_type','Product')->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();

        $data['rnd_keyword_list'] = Rnd_keyword::where('status',1)
                                    ->where('company_id',session()->get('pmz_user_company_id'))
                                    ->get();
        return view('rnd.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Rnd::where('id',$request->id)->first();

        if ($loginCheck){

            $keyword = $request->keyword;
            $keywords = "";

            foreach($keyword as $value) {
                if($keywords == ""){
                    $keywords = $value;
                }else{
                    $keywords = $keywords .','.$value;
                }
            } 

            $saveData = [];
            // $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['project_type'] = $request->project_type;
            $saveData['project_id'] = $request->project_id;
            $saveData['product_id'] = $request->product_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['keyword'] = $keywords;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Rnd updated successfully.');
            return redirect()->route('rnd');
        }else{
            toastr()->warning('Rnd already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Rnd::where('id',$id)->delete();
        toastr()->success('Rnd deleted successfully.');
        return redirect()->route('rnd');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Rnd::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Rnd status change successfully.');
        return redirect()->route('rnd');
    }

    public function completed(Request $request){
        $id = $request->id;

        $loginCheck = Rnd::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->is_completed){
                $loginCheck->update(["is_completed"=>0]);
            }else{
                $loginCheck->update(["is_completed"=>1]);
            }
        }

        toastr()->success('Rnd status change successfully.');
        return redirect()->route('rnd');
    }

    public function view(Request $request){
        $data = [];
        $data['rnd_id'] = $request->id;
        $data['details'] = Rnd::select(['rnds.*'])
                            ->where('id',$request->id)->first();

        $keyword = explode(',',$data['details']->keyword);

        $data['rnd_keyword'] = Rnd_keyword::whereIn('id',$keyword)->get();

        $data['rnd_log'] = Rnd_log::select(['rnd_logs.*','users.title as user_title','users.first_name','users.middle_name','users.last_name'])
                            ->leftJoin('users','users.id', '=', 'rnd_logs.user_id')
                            ->where('rnd_id',$request->id)->get();

        $data['user_list'] = Rnd_user::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image','rnd_users.is_completed','rnd_users.created_at'])->leftJoin('users', 'rnd_users.user_id', '=', 'users.id')->where('rnd_id',$request->id)->get();

        return view('rnd.view',$data);
    }

    public function log_save(Request $request){
        $input = $request->all();
        // dd($input);
        $project_version = Rnd_log::where('id',$request->id)->first();
        if($project_version){

            $saveData = [];
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            // dd($saveData);
            $project_version->update($saveData);

            toastr()->success('RND log updated successfully.');
        }else{

            $saveData = [];

            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['rnd_id'] = $request->rnd_id;
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['link'] = $request->link;
            $saveData['status'] = 1;
            Rnd_log::create($saveData);

            toastr()->success('RND log added successfully.');
        }
        return back()->withInput();
    }

    public function assign_user(Request $request){
        $input = $request->all();
        $rnd_id = isset($input['rnd_id'])?$input['rnd_id']:'';

        Rnd_user::where('rnd_id',$rnd_id)->delete();
        foreach($input as $key=>$val){
            if($key == 'rnd_id'){

            }else{
                $insertData = [
                    "rnd_id"=>$rnd_id,
                    "user_id"=>$val
                ];
                Rnd_user::create($insertData);
            }
        }

        toastr()->success('Assign user successfully.');
        return redirect()->back()->withInput();
    }
}
