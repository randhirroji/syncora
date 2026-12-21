<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Project;
use App\Models\User_time_sheet;
use App\Models\Client_time_sheet;

class Client_time_sheetController extends Controller
{

    public function download(Request $request){
        $data = [];

        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        return view('client_time_sheet.download',$data);
    }

    public function download_post(Request $request){
        $project_id = $request->project_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;


        $query = User_time_sheet::select(['user_time_sheets.sheet_date','users.id','users.title','users.first_name','users.middle_name','users.last_name','user_time_sheets.title as name','user_time_sheets.description','user_time_sheets.hours','user_time_sheets.minutes','project_versions.version_name'])
                    ->leftJoin('users', 'users.id', '=', 'user_time_sheets.user_id')
                    ->leftJoin('project_versions', 'project_versions.id', '=', 'user_time_sheets.project_version_id');

        if ($project_id) {
            $query->where(function ($q) use ($project_id) {
                $q->where('user_time_sheets.project_id', $project_id)
                  ->orWhere('user_time_sheets.product_id', $project_id);
            });
        } elseif (session()->get('pmz_user_company_id')) {
            $query->where('user_time_sheets.company_id', session()->get('pmz_user_company_id'));
        }

        if ($start_date) {
            $query->where('user_time_sheets.sheet_date', '>=', $start_date);
        }
        if ($end_date) {
            $query->where('user_time_sheets.sheet_date', '<=', $end_date);
        }

        $user_time_sheet = $query->orderBy('user_time_sheets.sheet_date','ASC')->get();

        $fileName = 'timesheet.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($user_time_sheet) {

            $file = fopen('php://output', 'w');

            // CSV Header
            fputcsv($file, [
                'SN',
                'User Name',
                'Version Name',
                'Date',
                'Hours',
                'Title',
                'Description'
            ]);

            // CSV Data

            $index = 1;
            foreach ($user_time_sheet as $row) {
                $full_name = "";

                if(strtolower((string)$row->title) != "other"){
                    $full_name = $full_name." ".$row->title;
                }
                $full_name = $full_name." ".$row->first_name;
                $full_name = $full_name." ".$row->middle_name;
                $full_name = $full_name." ".$row->last_name;
                $full_name = trim(preg_replace('/\s+/', ' ', $full_name));

                $hours = "";

                if($row->hours){
                    $hours = $row->hours.' Hours ';
                }
                if($row->minutes){
                    $hours = $hours . $row->minutes.' Min';
                }
                fputcsv($file, [
                    $index,
                    $full_name,
                    $row->version_name,
                    $row->sheet_date,
                    trim($hours),
                    $row->name,
                    $row->description
                ]);

                $index = $index + 1;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function upload(Request $request){
        $data = [];

        $data['project_list'] = Project::select(['projects.*','products.name as product_name'])
                            ->leftJoin('products', 'products.id', '=', 'projects.product_id')
                            ->where('projects.company_id',session()->get('pmz_user_company_id'))
                            ->where('projects.status',1)
                            ->orderBy('projects.id','DESC')->get();
        return view('client_time_sheet.upload',$data);
    }

    public function upload_post(Request $request){

        
        $validatedData = $request->validate([
                            'project_id' => 'required'
                        ]);

        // $input = $request->all();
        // dd($input);
        $saveData = [];
        if ($image = $request->file('csv_file')){
            $saveData['csv_file'] = uniqid().'_'.time().'.'.$image->getClientOriginalExtension();


            $destinationPath = public_path('/uploads/client_time_sheet');
            $image->move($destinationPath, $saveData['csv_file']);
        }
        $saveData['project_id'] = $request->project_id;
        $saveData['company_id'] = session()->get('pmz_user_company_id');
        $saveData['status'] = 1;

        Client_time_sheet::create($saveData);
    
        toastr()->success('Client time sheet upoaded successfully.');
        return redirect()->route('client_time_sheet.upload');
    }
    
}
