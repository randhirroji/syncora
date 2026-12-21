<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Business_document;
use App\Models\Business_document_category;

class Business_documentController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $categoryId = trim((string) $request->category_id);

        $data['category_id'] = $categoryId;
        $data['category_list'] = Business_document_category::where('status',1)
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', $companyId)
                  ->orWhereNull('company_id');
            })->orderBy('name', 'ASC')->get();

        $query = Business_document::where('company_id',$companyId)->orderBy('created_at','DESC');
        if ($categoryId !== '') {
            $query->where(function ($q) use ($categoryId) {
                $q->where('category_ids', $categoryId)
                  ->orWhere('category_ids', 'like', $categoryId . ',%')
                  ->orWhere('category_ids', 'like', '%,' . $categoryId)
                  ->orWhere('category_ids', 'like', '%,' . $categoryId . ',%');
            });
        }

        $data['total_count'] = (clone $query)->count();
        $data['active_count'] = (clone $query)->where('status', 1)->count();
        $data['inactive_count'] = (clone $query)->where('status', 0)->count();
        $data['this_month_count'] = (clone $query)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();

        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['title', 'description', 'link'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        return view('business_document.list',$data);
    }

    public function add(){
        $data = [];
        $data['business_document_category_list'] = Business_document_category::where('status',1)
            ->where(function ($query) {
                $query->where('company_id', session()->get('pmz_user_company_id'))
                      ->orWhereNull('company_id');
            })->get();
        return view('business_document.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);
        $loginCheck = Business_document::where('company_id',session()->get('pmz_user_company_id'))->where('title',$request->title)->first();

        if (!$loginCheck){
            $categorys = "";

            if(!empty($request->categorys) && is_array($request->categorys)){
                $categorys = implode(",",$request->categorys);
            }

            $saveData = [];
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['title'] = $request->title;
            $saveData['link'] = $request->link;
            $saveData['description'] = $request->description;
            $saveData['category_ids'] = $categorys;
            $saveData['status'] = $request->status;

            Business_document::create($saveData);
            toastr()->success('Business Document added successfully.');
            return redirect()->route('business_document');
        }else{
            toastr()->warning('Business Document already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['business_document_category_list'] = Business_document_category::where('status',1)
            ->where(function ($query) {
                $query->where('company_id', session()->get('pmz_user_company_id'))
                      ->orWhereNull('company_id');
            })->get();
        $data['details'] = Business_document::where('id',$request->id)->first();
        if(!$data['details']){
            abort(404);
        }

        $data['dt_ids'] = array_filter(explode(',', (string)$data['details']->category_ids));
        $dt_names = !empty($data['dt_ids'])
            ? Business_document_category::whereIn('id', $data['dt_ids'])->pluck('name')->toArray()
            : [];
        $data['details']->category_names = implode(', ', $dt_names);
        return view('business_document.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'title' => 'required'
                        ]);

        $input = $request->all();
        $loginCheck = Business_document::where('id',$request->id)->first();

        if ($loginCheck){

            $categorys = "";

            if(!empty($request->categorys) && is_array($request->categorys)){
                $categorys = implode(",",$request->categorys);
            }

            $saveData = [];
            $saveData['title'] = $request->title;
            $saveData['link'] = $request->link;
            $saveData['description'] = $request->description;
            $saveData['category_ids'] = $categorys;
            $saveData['status'] = $request->status;

            $loginCheck->update($saveData);

            toastr()->success('Business Document updated successfully.');
            return redirect()->route('business_document');
        }else{
            toastr()->warning('Business Document already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Business_document::where('id',$id)->delete();
        toastr()->success('Business Document deleted successfully.');
        return redirect()->route('business_document');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Business_document::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Business Document status change successfully.');
        return redirect()->route('business_document');
    }
    
}
