<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;

use App\Models\Product;

class ProductController extends Controller
{

    public function list(Request $request){
        $data = [];
        $companyId = session()->get('pmz_user_company_id');
        $query = Product::where('company_id', $companyId)->orderBy('created_at','DESC');
        $perPage = $this->getPerPage($request);
        $status = $this->applyStatusFilter($query, 'status', $request);
        $search = $this->applyTableSearch($query, ['name', 'description'], $request);
        $data['list'] = $query->paginate($perPage)->withQueryString();
        $data['search'] = $search;
        $data['per_page'] = $perPage;
        $data['status'] = $status;
        $data['total_count'] = Product::where('company_id', $companyId)->count();
        $data['active_count'] = Product::where('company_id', $companyId)->where('status',1)->count();
        $data['recently_added'] = Product::where('company_id', $companyId)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        return view('product.list',$data);
    }

    public function add(){
        $data = [];
        return view('product.add',$data);
    }

    public function save(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);
        $loginCheck = Product::where('company_id',session()->get('pmz_user_company_id'))->where('name',$request->name)->first();

        if (!$loginCheck){

            $saveData = [];
            if ($image = $request->file('icon')){
                $saveData['icon'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/product/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['icon']);


                $destinationPath = public_path('/uploads/product');
                $image->move($destinationPath, $saveData['icon']);
            }
            $saveData['company_id'] = session()->get('pmz_user_company_id');
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;

            Product::create($saveData);
            toastr()->success('Product added successfully.');
            return redirect()->route('product');
        }else{
            toastr()->warning('Product already exist');
            return back()->withInput();
        }
    }

    public function edit(Request $request){
        $data = [];
        $data['details'] = Product::where('id',$request->id)->first();
        return view('product.edit',$data);
    }

    public function update(Request $request){
        $validatedData = $request->validate([
                            'name' => 'required'
                        ]);

        $input = $request->all();
        // dd($input);
        $loginCheck = Product::where('id',$request->id)->first();

        if ($loginCheck){

            $saveData = [];
            if ($image = $request->file('icon')){
                $saveData['icon'] = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/product/thumbnail');
                $img = Image::make($image->getRealPath());
                $img->resize(100, null, function ($constraint) {
                    $constraint->aspectRatio();
                })->save($destinationPath.'/'.$saveData['icon']);


                $destinationPath = public_path('/uploads/product');
                $image->move($destinationPath, $saveData['icon']);

                if($loginCheck->icon){
                    if (file_exists(public_path('uploads/product/'.$loginCheck->icon))) {
                        unlink(public_path('uploads/product/'.$loginCheck->icon));
                    }
                    if (file_exists(public_path('uploads/product/thumbnail/'.$loginCheck->icon))) {
                        unlink(public_path('uploads/product/thumbnail/'.$loginCheck->icon));
                    }
                }
            }
            $saveData['name'] = $request->name;
            $saveData['description'] = $request->description;
            $saveData['status'] = $request->status;
            // dd($saveData);
            $loginCheck->update($saveData);

            toastr()->success('Product updated successfully.');
            return redirect()->route('product');
        }else{
            toastr()->warning('Product already exist');
            return back()->withInput();
        }
    }
    
    public function delete(Request $request){
        $id = $request->id;
        Product::where('id',$id)->delete();
        toastr()->success('Product deleted successfully.');
        return redirect()->route('product');
    }

    public function change(Request $request){
        $id = $request->id;

        $loginCheck = Product::where('id',$request->id)->first();

        if($loginCheck){
            if($loginCheck->status){
                $loginCheck->update(["status"=>0]);
            }else{
                $loginCheck->update(["status"=>1]);
            }
        }

        toastr()->success('Product status change successfully.');
        return redirect()->route('product');
    }

    public function data_sync(Request $request){
        
        $product = Product::where('product_id',$value['id'])->where('company_id',session()->get('pmz_user_company_id'))->first();

        $data = $response->json();

        foreach($data as $value){
            // dd($value['id']);
            $product = Product::where('product_id',$value['id'])->first();

            if($product){
                $saveData = [];
                $saveData['name'] = $value['name'];
                $saveData['description'] = $value['description'];
                $product->update($saveData);
            }else{
                $saveData = [];
                $saveData['company_id'] = session()->get('pmz_user_company_id');
                $saveData['product_id'] = $value['id'];
                $saveData['name'] = $value['name'];
                $saveData['description'] = $value['description'];
                Product::create($saveData);
            }
        }

        toastr()->success('Product data sync successfully.');
        return redirect()->route('product');

    }
    
}
