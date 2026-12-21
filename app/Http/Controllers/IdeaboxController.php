<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Ideabox;
use App\Models\Ideabox_tag;

class IdeaboxController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Ideabox::where('company_id',session()->get('pmz_user_company_id'));

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['this_month_count'] = (clone $query)->where('created_at', '>=', now()->startOfMonth())->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['title', 'description'], $request);

        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('ideabox.list',$data);
    }

    public function add(){
        $data = [];
        $data['ideabox_tag_list'] = Ideabox_tag::where('company_id',session()->get('pmz_user_company_id'))->get();
        return view('ideabox.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Ideabox::where('title',$request->title)->first();

        if (!$loginCheck){

            $tag_id = "";
            if($request->tag_id){
               $tag_id = implode(',', $request->tag_id);
            }
            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['ideabox_tags'] = $tag_id;
            $saveData['status'] = $request->status;

            Ideabox::create($saveData);
            toastr()->success('Ideabox added successfully.');
            return redirect()->route('ideabox');
        }else{
            toastr()->warning('Ideabox already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['ideabox_tag_list'] = Ideabox_tag::where('company_id',session()->get('pmz_user_company_id'))->get();
        $data['details'] = Ideabox::where('id',$request->id)->first();

        if($data['details']){
            $data['details']->tag_name = "";

            $ideabox_tag = Ideabox_tag::whereIn('id',explode(',', $data['details']->ideabox_tags))->get();
            $data['tag_list'] = [];
            foreach($ideabox_tag as $val){
                array_push($data['tag_list'], $val->id);
                if($data['details']->tag_name){
                    $data['details']->tag_name = $data['details']->tag_name.", ".$val->name;
                }else{
                    $data['details']->tag_name = $val->name;
                }
            }
        }
        return view('ideabox.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Ideabox::where('id',$request->id)->first();

        if ($loginCheck){
            $tag_id = "";
            if($request->tag_id){
               $tag_id = implode(',', $request->tag_id);
            }
            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['description'] = $request->description;
            $saveData['ideabox_tags'] = $tag_id;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Ideabox updated successfully.');
            return redirect()->route('ideabox');
        }else{
            toastr()->warning('Ideabox already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Ideabox::where('id',$id)->delete();
        toastr()->success('Ideabox deleted successfully.');
        return redirect()->route('ideabox');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Ideabox::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Ideabox status change successfully.');
        return redirect()->route('ideabox');
    }

    public function tag_save(Request $request){
        $name = trim((string) $request->name);
        $data = [];
        $data['result'] = [];
        $data['latest_data'] = null;
        $data['status'] = false;

        if ($name === '') {
            $data['message'] = 'Tag name is required.';
            return response()->json($data);
        }

        $companyId = session()->get('pmz_user_company_id');
        $ideabox_tag = Ideabox_tag::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if(!$ideabox_tag){
            $saveData = [];
            $saveData['company_id'] = $companyId;
            $saveData['name'] = $name;
            $saveData['status'] = 1;

            $latestData = Ideabox_tag::create($saveData);

            $data['status'] = true;
            $data['latest_data'] = $latestData;
            $data['result'] = Ideabox_tag::where('company_id', $companyId)->get();
        } else {
            $data['message'] = 'Tag already exist.';
        }

        return response()->json($data);
    }
    
}
