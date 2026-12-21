<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Carbon\Carbon;

use App\Models\Holiday;
use App\Models\Holiday_master;
use App\Models\Financial_year;
use App\Models\Country;

class HolidayController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $financialYearId = $request->financial_year_id;

        $data['financial_year_id'] = $financialYearId;
        $data['financial_year_list'] = Financial_year::when($companyId, function ($q) use ($companyId) {
                        $q->where('company_id', $companyId);
                    })
                    ->where('status', 1)
                    ->orderBy('start_date', 'DESC')
                    ->get();

        $listQuery = Holiday::select(['holidays.*','holiday_masters.name as holiday_master_name','financial_years.title as financial_year_title'])
                        ->leftJoin('holiday_masters', 'holiday_masters.id', '=', 'holidays.holiday_master_id')
                        ->leftJoin('financial_years', 'holidays.financial_year_id', '=', 'financial_years.id');

        if ($companyId) {
            $listQuery->where('holidays.company_id', $companyId);
        }
        if ($financialYearId) {
            $listQuery->where('holidays.financial_year_id', $financialYearId);
        }

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($listQuery, 'holidays.status', $request);
        $search = $this->applyTableSearch($listQuery, ['holiday_masters.name', 'financial_years.title', 'holidays.t_start', 'holidays.t_end'], $request);
        $data['list'] = $listQuery->orderBy('holidays.created_at','DESC')->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;

        $baseQuery = Holiday::query();
        if ($companyId) {
            $baseQuery->where('company_id', $companyId);
        }
        if ($financialYearId) {
            $baseQuery->where('financial_year_id', $financialYearId);
        }

        $sumDays = function ($holiday) {
            return Carbon::parse($holiday->t_start)->diffInDays(Carbon::parse($holiday->t_end)) + 1;
        };

        $data['total_count'] = (clone $baseQuery)->get()->sum($sumDays);
        $data['upcoming_count'] = (clone $baseQuery)->whereDate('t_start', '>=', Carbon::today())->get()->sum($sumDays);
        $data['past_count'] = (clone $baseQuery)->whereDate('t_start', '<', Carbon::today())->get()->sum($sumDays);
        $data['month_count'] = (clone $baseQuery)->where(function ($query) {
                                    $query->whereBetween('t_start', [
                                        now()->startOfMonth(),
                                        now()->endOfMonth()
                                    ])
                                    ->orWhereBetween('t_end', [
                                        now()->startOfMonth(),
                                        now()->endOfMonth()
                                    ]);
                                })->get()->sum($sumDays);
        return view('holiday.list',$data);
    }

    public function add(){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['holiday_master_list'] = Holiday_master::where('status',1)->get();
        return view('holiday.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'financial_year_id' => 'required',
                            'holiday_master_id' => 'required',
                            't_start' => 'required',
                            't_end' => 'required'
                        ]);
        // $loginCheck = Holiday::where('title',$request->title)->first();

        if (1){

            $saveData = [];
            if ($image = $request->file('holiday_image')){
                $saveData['holiday_image'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/holiday_image/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['holiday_image']);


                $destinationPath = public_path('/uploads/holiday_image');
                $image->move($destinationPath, $saveData['holiday_image']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['holiday_master_id'] = $request->holiday_master_id;
            $saveData['description'] = $request->description;
            $saveData['t_start'] = $request->t_start;
            $saveData['t_end'] = $request->t_end;
            $saveData['status'] = $request->status;

            Holiday::create($saveData);
            
            toastr()->success('Holiday added successfully.');
            return redirect()->route('holiday');
        }else{
            toastr()->warning('Holiday already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['country_list'] = Country::where('status',1)->get();
        $data['financial_year_list'] = Financial_year::where('company_id',session()->get('pmz_user_company_id'))->where('status',1)->get();
        $data['holiday_master_list'] = Holiday_master::where('status',1)->get();
        $data['details'] = Holiday::where('id',$request->id)->first();
        if($data['details']){
            $fy = Financial_year::where('id', $data['details']->financial_year_id)->first();
            $data['details']->financial_year_title = ($fy) ? $fy->title : '';

            $hm = Holiday_master::where('id', $data['details']->holiday_master_id)->first();
            $data['details']->holiday_master_name = ($hm) ? $hm->name : '';
        }
        
        return view('holiday.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'financial_year_id' => 'required',
                            'holiday_master_id' => 'required',
                            't_start' => 'required',
                            't_end' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Holiday::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('holiday_image')){
                $saveData['holiday_image'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/holiday_image/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['holiday_image']);


                $destinationPath = public_path('/uploads/holiday_image');
                $image->move($destinationPath, $saveData['holiday_image']);

                if($loginCheck->holiday_image){
                    if (file_exists(public_path('uploads/holiday_image/'.$loginCheck->holiday_image))) {
                        unlink(public_path('uploads/holiday_image/'.$loginCheck->holiday_image));
                    }
                    if (file_exists(public_path('uploads/holiday_image/thumbnail/'.$loginCheck->holiday_image))) {
                        unlink(public_path('uploads/holiday_image/thumbnail/'.$loginCheck->holiday_image));
                    }
                }
            }
            $saveData['holiday_master_id'] = $request->holiday_master_id;
            $saveData['financial_year_id'] = $request->financial_year_id;
            $saveData['description'] = $request->description;
            $saveData['t_start'] = $request->t_start;
            $saveData['t_end'] = $request->t_end;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);

            toastr()->success('Holiday updated successfully.');
            return redirect()->route('holiday');
        }else{
            toastr()->warning('Holiday already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Holiday::where('id',$id)->delete();
        toastr()->success('Holiday deleted successfully.');
        return redirect()->route('holiday');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Holiday::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Holiday status change successfully.');
        return redirect()->route('holiday');
    }
    
}
