<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandsController extends Controller
{
    public function index(){
        $brands=Brands::paginate(10);
        if($brands->isEmpty()){
            return response()->json([
                'message'=>'brands unavailable',
            ], 200);
        }
        return response()->json([
            'brands'=>$brands->items(),
            'pagination'=>[
                'current_page'=>$brands->currentPage(),
                'last_page'=>$brands->lastPage(),
                'per_page'=>$brands->perPage(),
                'total'=>$brands->total(),
                'next_page_url'=>$brands->nextPageUrl(),
                'previous_page_url'=>$brands->previousPageUrl(),
            ],
        ], 200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'product_brand'=>'required|string|max:50',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([$errorMessage],400);
        }

        $brands=Brands::create($request->all());
        return response()->json([
            'brands'=>$brands,
        ],200);
    }

    public function show(string $id){
        $brand=Brands::find($id);
        if($brand){
            return response()->json([
                'brand'=>$brand,
            ],200);
        }else{
            return response()->json([
                'message'=>'merk tidak ditemukan.',
            ],404);
        }
    }

    public function update(Request $request,string $id){
        $validator=Validator::make($request->all(),[
            'brand_name'=>'required|string|max:50',
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([
                $errorMessage
            ],400);
        }

        $brand=Brands::find($id);
        if(!$brand){
            return response()->json([
                'message'=>'merk tidak ditemukan',
            ],200);
        }

        $brand->update($request->all());
        return response()->json([
            'message'=>'merk berhasil diupdate',
        ],200);
    }

    public function destroy(string $id){
        $brand=Brands::find($id);
        if(!$brand){
            return response()->json([
                'message'=>'merk tidak ditemukan',

            ],404);
        }

        $brand->delete();
        return response()->json([
            'message'=>'merk berhasil dihapus.',
        ],200);
    }
}
