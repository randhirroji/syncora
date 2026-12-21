<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use Carbon\Carbon;

use App\Models\Databasebackup;

class DatabasebackupController extends Controller
{
    
    public function index(Request $request){
        $data = [];
        $query = Databasebackup::orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $search = $this->applyTableSearch($query, ['name'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['total_count'] = Databasebackup::count();
        $data['active_count'] = Databasebackup::where('status',1)->count();
        $data['recently_added'] = Databasebackup::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        return view('databasebackup.list',$data);
    }

    public function now(Request $request){
        
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host = env('DB_HOST');

        $filename = 'backup_' . date('Y_m_d_H_i_s') . '.sql';

        $path = public_path('uploads/backup/' . $filename);

        $mysqldump = 'mysqldump';
        if (file_exists('D:\\xampp\\mysql\\bin\\mysqldump.exe')) {
            $mysqldump = '"D:\\xampp\\mysql\\bin\\mysqldump.exe"';
        } elseif (file_exists('C:\\xampp\\mysql\\bin\\mysqldump.exe')) {
            $mysqldump = '"C:\\xampp\\mysql\\bin\\mysqldump.exe"';
        }

        $command = sprintf(
            '%s --user="%s" --password="%s" --host="%s" "%s" > "%s" 2>&1',
            $mysqldump,
            $username,
            $password,
            $host,
            $database,
            $path
        );

        // $command = sprintf(
        //     '"D:\\xampp\\mysql\\bin\\mysqldump.exe" --user="%s" --password="%s" --host="%s" "%s" > "%s" 2>&1',
        //     $username,
        //     $password,
        //     $host,
        //     $database,
        //     $path
        // );
        
        $output = [];
        $resultCode = null;

        exec($command, $output, $resultCode);
        
        $saveData = [
            "name"=>$filename,
            "status"=>1
        ];
        $res = Databasebackup::create($saveData);
        // 
        return redirect()->back()->withInput();
    }

    public function delete(Request $request){

        $id = $request->id;

        $info = Databasebackup::where('id',$id)->first();
        if ($info){
            $filename = public_path('uploads/backup').'/'.$info->name;
            if (file_exists($filename)) {
                chmod($filename, 0644);
                unlink($filename);
            }
            $info->delete();
        }
        return redirect()->back()->withInput();
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Databasebackup::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Database backup status change successfully.');
        return redirect()->route('databasebackup');
    }
    

}
