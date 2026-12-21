<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Notification;
use App\Models\Notification_type;

class NotificationController extends Controller
{

    public function list(Request $request){
        $data = [];
        $query = Notification::select(['notifications.*','notification_types.name as notification_type_name'])
                            ->leftJoin('notification_types', 'notification_types.id', '=', 'notifications.notification_type_id')
                            ->where('notifications.company_id',session()->get('pmz_user_company_id'))
                            ->orderBy('notifications.created_at','DESC');

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('notifications.status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('notifications.status', 0)->count();
        $data['new_this_month_count'] = (clone $query)->where('notifications.created_at', '>=', now()->startOfMonth())->count();

        $notificationTypeId = (string) $request->input('notification_type_id', '');
        if ($notificationTypeId !== '') {
            $query->where('notifications.notification_type_id', $notificationTypeId);
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'notifications.status', $request);
        $search = $this->applyTableSearch($query, ['notifications.name', 'notification_types.name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['notification_type_list'] = Notification_type::where('status', 1)->get();
        $data['notification_type_id'] = $notificationTypeId;
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('notification.list',$data);
    }

    public function add(){
        $data = [];
        $data['notification_type'] = Notification_type::where('status',1)->get();
        return view('notification.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        //$loginCheck = Notification::where('type_name',$request->type_name)->first();

        if (1){

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['notification_type_id'] = $request->notification_type_id;
            $saveData['cron_type'] = $request->cron_type;
            $saveData['cron_data'] = $request->cron_data;
            $saveData['status'] = $request->status;

            $role = Notification::create($saveData);
            
            toastr()->success('Notification added successfully.');
            return redirect()->route('notification');
        }else{
            toastr()->warning('Notification already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['notification_type'] = Notification_type::where('status',1)->get();
        $data['details'] = Notification::where('id',$request->id)->first();
        if($data['details']){
            $nt = Notification_type::where('id', $data['details']->notification_type_id)->first();
            $data['details']->notification_type_name = ($nt) ? $nt->name : '';

            $cron_map = [1 => 'Daily', 2 => 'Weekly', 3 => 'Monthly', 4 => 'Yearly'];
            $data['details']->cron_type_name = isset($cron_map[$data['details']->cron_type]) ? $cron_map[$data['details']->cron_type] : '';
        }
        return view('notification.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Notification::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['notification_type_id'] = $request->notification_type_id;
            $saveData['cron_type'] = $request->cron_type;
            $saveData['cron_data'] = $request->cron_data;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Notification updated successfully.');
            return redirect()->route('notification');
        }else{
            toastr()->warning('Notification already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Notification::where('id',$id)->delete();
        toastr()->success('Notification deleted successfully.');
        return redirect()->route('notification');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Notification::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Notification status change successfully.');
        return redirect()->route('notification');
    }
    
}
