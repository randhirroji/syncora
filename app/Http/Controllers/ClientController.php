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

use App\Models\Client;
use App\Models\Country;

class ClientController extends Controller
{

    public function list(Request $request){
        $data = [];
        $perPage = $this->getPerPage($request);
        $query = Client::where('company_id',session()->get('pmz_user_company_id'));
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['first_name', 'middle_name', 'last_name', 'username', 'email'], $request);
        $data['list'] = $query->orderBy('created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Client::where('company_id',session()->get('pmz_user_company_id'))->count();
        $data['active_count'] = Client::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->count();
        $data['recently_added'] = Client::where('company_id',session()->get('pmz_user_company_id'))->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('client.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        return view('client.add',$data);
    }

    public function save(Request $request){
        $input = $request->all();
        // dd($input);
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        // $loginCheck = Client::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (1){

            $saveData = [];
            if ($image = $request->file('profile_image')){
                $saveData['profile_image'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/client/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['profile_image']);


                $destinationPath = public_path('/uploads/client');
                $image->move($destinationPath, $saveData['profile_image']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['country_id'] = $request->country_id;
            $saveData['username'] = $request->username;
            $saveData['email'] = $request->email;
            $saveData['password'] = $request->password;
            $saveData['qrcode_password'] = rand(100000, 999999);
            $saveData['verification_code'] = md5(time().$request->email);
            $saveData['status'] = $request->status;

            $client = Client::create($saveData);

            $qrcode_name = md5($client->id.time()).'.png';

            QrCode::format('png')
                ->size(300)
                ->generate(
                    url('/client/detail/'.$client->id),
                    public_path('uploads/client_qrcode/'.$qrcode_name)
                );
            
            $client->update([
                'qrcode_name' => $qrcode_name
            ]);
        
            toastr()->success('Client added successfully.');
            return redirect()->route('client');
        }else{
            toastr()->warning('Client already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['details'] = Client::where('id',$request->id)->first();
        if($data['details']){
            $country = Country::where('id',$data['details']->country_id)->first();
            $data['details']->country_name = ($country)?$country->name:'';
        }
        return view('client.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Client::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('profile_image')){
                $saveData['profile_image'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/client/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['profile_image']);


                $destinationPath = public_path('/uploads/client');
                $image->move($destinationPath, $saveData['profile_image']);

                if($loginCheck->profile_image){
                    if (file_exists(public_path('uploads/client/'.$loginCheck->profile_image))) {
                        unlink(public_path('uploads/client/'.$loginCheck->profile_image));
                    }
                    if (file_exists(public_path('uploads/client/thumbnail/'.$loginCheck->profile_image))) {
                        unlink(public_path('uploads/client/thumbnail/'.$loginCheck->profile_image));
                    }
                }
            }
            if($request->password){
                $saveData['password'] = $request->password;
            }
            $saveData['branch_id'] = $request->branch_id;
            $saveData['title'] = $request->title;
            $saveData['first_name'] = $request->first_name;
            $saveData['middle_name'] = $request->middle_name;
            $saveData['last_name'] = $request->last_name;
            $saveData['country_id'] = $request->country_id;
            $saveData['username'] = $request->username;
            $saveData['email'] = $request->email;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);
            toastr()->success('Client updated successfully.');
            return redirect()->route('client');
        }else{
            toastr()->warning('Client already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Client::where('id',$id)->delete();
        toastr()->success('Client deleted successfully.');
        return redirect()->route('client');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Client::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Client status change successfully.');
        return redirect()->route('client');
    }

    public function change_password(Request $request){
        $id = $request->id;

        $loginCheck = Client::where('id',$request->id)->first();

        if($loginCheck){
            $password = rand(100000, 999999);
            $qrcode_password_date = date('Y-m-d');
            $loginCheck->update(["qrcode_password"=>$password,'qrcode_password_date'=>$qrcode_password_date]);
        }

        toastr()->success('Client password change successfully.');
        return redirect()->route('client');
    }

    public function download(Request $request){
        $id = $request->id;


        $data = [];
        $data['client_detail'] = Client::where('id',$request->id)->first();

        $pdf = Pdf::loadView('template/client_qrcode', $data);

        return $pdf->download('client_qrcode.pdf');
    }
    
}
