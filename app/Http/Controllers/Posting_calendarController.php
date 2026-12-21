<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Posting_calendar;
use App\Models\Posting_calendar_type;
use App\Models\Social_media_platform;
use App\Models\Posting_calendar_social_media;
use App\Models\User;
use App\Models\Posting_calendar_user;
use App\Models\Client;

class Posting_calendarController extends Controller
{

    public function list(Request $request){
        $data = [];
        $data['client_id'] = $request->client_id;
        $data['posting_status'] = $request->posting_status;
        $data['client_list'] = Client::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        $query = Posting_calendar::where('company_id',session()->get('pmz_user_company_id'));

        if($data['posting_status']){
            $query->where('posting_status',$data['posting_status']);
        }
        if($data['client_id']){
            $query->where('client_id',$data['client_id']);
        }

        $query->orderBy('created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['done_count'] = (clone $query)->where('posting_status', 1)->count();
        $data['pending_count'] = (clone $query)->where('posting_status', 2)->count();
        $data['not_posted_count'] = (clone $query)->where(function ($q) {
            $q->whereNotIn('posting_status', [1, 2])->orWhereNull('posting_status');
        })->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['post', 'topic', 'content_category', 'hashtags', 'notes', 'post_date'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('posting_calendar.list',$data);
    }

    public function add(){
        $data = [];
        $data['posting_calendar_type_list'] = Posting_calendar_type::select('id','name')->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['social_media_platform_list'] = Social_media_platform::select('id','name')
            ->where(function ($query) {
                $query->where('company_id', session()->get('pmz_user_company_id'))
                      ->orWhereNull('company_id');
            })->where('status',1)->get();
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['client_list'] = Client::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        return view('posting_calendar.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'posting_calendar_type_id' => 'required'
                        ]);
        $input = $request->all();
        // dd($input);
        // $loginCheck = Social_media_platform::where('name',$request->name)->where('company_id',session()->get('pmz_user_company_id'))->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['posting_calendar_type_id'] = $request->posting_calendar_type_id;
            $saveData['client_id'] = $request->client_id;
            $saveData['post_date'] = $request->post_date;
            $saveData['post_day'] = $request->post_day;
            $saveData['content_category'] = $request->content_category;
            $saveData['topic'] = $request->topic;
            $saveData['post'] = $request->post;
            $saveData['creative_asset'] = $request->creative_asset;
            $saveData['graphic_links'] = $request->graphic_links;
            $saveData['graphic_approved'] = $request->graphic_approved;
            $saveData['cta'] = $request->cta;
            $saveData['hashtags'] = $request->hashtags;
            $saveData['posting_time'] = $request->posting_time;
            $saveData['notes'] = $request->notes;
            $saveData['posting_status'] = $request->posting_status;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $social_media_platform = Posting_calendar::create($saveData);

            $social_media_links = $request->social_media_links;

            if($social_media_links && count($social_media_links)){
                $insertData = [];
                $insertData['posting_calendar_id'] = $social_media_platform->id;
                foreach($social_media_links as $key=>$value){
                    $insertData['social_media_platform_id'] = $key;
                    $insertData['link'] = $value;
                    Posting_calendar_social_media::create($insertData);
                }
            }

            $users = $request->users;
            if($users && count($users)){
                $insertData = [];
                $insertData['posting_calendar_id'] = $social_media_platform->id;
                foreach($users as $key=>$value){
                    $insertData['user_id'] = $value;
                    Posting_calendar_user::create($insertData);
                }
            }
        
            toastr()->success('Posting calendar added successfully.');
            return redirect()->route('posting_calendars');
        }else{
            toastr()->warning('Posting calendar platform already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Posting_calendar::where('id',$request->id)->first();
        if($data['details']){
            $pct = Posting_calendar_type::where('id', $data['details']->posting_calendar_type_id)->first();
            $data['details']->posting_calendar_type_name = ($pct) ? $pct->name : '';
            $c = Client::where('id', $data['details']->client_id)->first();
            if($c){
                $c_title = (strtolower($c->title) != "other" && $c->title) ? $c->title . ' ' : '';
                $data['details']->client_name = trim($c_title . $c->first_name . ' ' . $c->middle_name . ' ' . $c->last_name);
            }else{
                $data['details']->client_name = '';
            }
        }
        $data['posting_calendar_type_list'] = Posting_calendar_type::select('id','name')->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['social_media_platform_list'] = Social_media_platform::select('id','name')
            ->where(function ($query) {
                $query->where('company_id', session()->get('pmz_user_company_id'))
                      ->orWhereNull('company_id');
            })->where('status',1)->get();
        $data['user_list'] = User::select(['users.id','users.title','users.first_name','users.middle_name','users.last_name','users.profile_image'])->where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->where('users.is_update',1)->where('users.is_verified',1)->get();
        $data['client_list'] = Client::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();

        $data['posting_calendar_social_media'] = Posting_calendar_social_media::select(['posting_calendar_social_media.*','social_media_platforms.name as social_media_platform_name'])
                    ->leftJoin('social_media_platforms', 'social_media_platforms.id', '=', 'posting_calendar_social_media.social_media_platform_id')
                    ->where('posting_calendar_id',$request->id)->get();

        $posting_calendar_user = Posting_calendar_user::where('posting_calendar_id',$request->id)->get();

        $data['posting_calendar_user'] = [];

        foreach ($posting_calendar_user as $key => $value) {
            array_push($data['posting_calendar_user'], $value->user_id);
        }
        return view('posting_calendar.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'posting_calendar_type_id' => 'required'
                        ]);

        $input = $request->all();
        // dd($input);
        $loginCheck = Posting_calendar::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['posting_calendar_type_id'] = $request->posting_calendar_type_id;
            $saveData['client_id'] = $request->client_id;
            $saveData['post_date'] = $request->post_date;
            $saveData['post_day'] = $request->post_day;
            $saveData['content_category'] = $request->content_category;
            $saveData['topic'] = $request->topic;
            $saveData['post'] = $request->post;
            $saveData['creative_asset'] = $request->creative_asset;
            $saveData['graphic_links'] = $request->graphic_links;
            $saveData['graphic_approved'] = $request->graphic_approved;
            $saveData['cta'] = $request->cta;
            $saveData['hashtags'] = $request->hashtags;
            $saveData['posting_time'] = $request->posting_time;
            $saveData['notes'] = $request->notes;
            $saveData['posting_status'] = $request->posting_status;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            Posting_calendar_social_media::where('posting_calendar_id',$request->id)->delete();
            $social_media_links = $request->social_media_links;


            if($social_media_links && count($social_media_links)){
                $insertData = [];
                $insertData['posting_calendar_id'] = $request->id;
                foreach($social_media_links as $key=>$value){
                    $insertData['social_media_platform_id'] = $key;
                    $insertData['link'] = $value;
                    Posting_calendar_social_media::create($insertData);
                }
            }

            Posting_calendar_user::where('posting_calendar_id',$request->id)->delete();
            $users = $request->users;
            if($users && count($users)){
                $insertData = [];
                $insertData['posting_calendar_id'] = $request->id;
                foreach($users as $key=>$value){
                    $insertData['user_id'] = $value;
                    Posting_calendar_user::create($insertData);
                }
            }

            toastr()->success('Posting calendar updated successfully.');
            return redirect()->route('posting_calendars');
        }else{
            toastr()->warning('Posting calendar already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Posting_calendar::where('id',$id)->delete();
        toastr()->success('Posting calendar deleted successfully.');
        return redirect()->route('posting_calendars');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Posting_calendar::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Posting calendar status change successfully.');
        return redirect()->route('posting_calendars');
    }
}
