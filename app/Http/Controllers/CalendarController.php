<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\User;
use App\Models\User_time_sheet;
use DB;

class CalendarController extends Controller
{

    public function list(){
        $data = [];

        $list = User_time_sheet::select(['user_time_sheets.*','projects.project_name','projects.project_icon'])->leftJoin('projects', 'projects.id', '=', 'user_time_sheets.project_id');

        if(session()->get('pmz_user_type') == "company"){
            $list = $list->where('user_time_sheets.company_id',session()->get('pmz_user_company_id'));
        }else{
            $list = $list->where('user_time_sheets.user_id',session()->get('pmz_user_id'));
        }
        $list = $list->orderBy('user_time_sheets.created_at','DESC')->get();

        $data['timesheet_list'] = [];
        foreach($list as $value){
            $data['timesheet_list'][$value->sheet_date][] = $value;
        }

        return view('calendar.list',$data);
    }
    
}
