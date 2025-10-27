<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{
    public function index(){
        $categories=Categories::paginate(10);
        if($categories->isEmpty()){
            return response()->json([
                'message'=>'categories unavailable',
            ], 200);
        }
        return response()->json([
            'categories'=>$categories->items(),
            'pagination'=>[
                'current_page'=>$categories->currentPage(),
                'last_page'=>$categories->lastPage(),
                'per_page'=>$categories->perPage(),
                'total'=>$categories->total(),
                'next_page_url'=>$categories->nextPageUrl(),
                'previous_page_url'=>$categories->previousPageUrl(),
            ],
        ], 200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'product_category'=>'required|string|max:50',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([$errorMessage],400);
        }

        $categories=Categories::create($request->all());
        return response()->json([
            'categories'=>$categories,
        ],200);
    }

    public function show(string $id){
        $category=Categories::find($id);
        if($category){
            return response()->json([
                'category'=>$category,
            ],200);
        }else{
            return response()->json([
                'message'=>'kategori tidak ditemukan.',
            ],404);
        }
    }

    public function update(Request $request,string $id){
        $validator=Validator::make($request->all(),[
            'category_name'=>'required|string|max:50',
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

        $category=Categories::find($id);
        if(!$category){
            return response()->json([
                'message'=>'kategori tidak ditemukan',
            ],200);
        }

        $category->update($request->all());
        return response()->json([
            'message'=>'kategori berhasil diupdate',
        ],200);
    }

    public function destroy(string $id){
        $category=Categories::find($id);
        if(!$category){
            return response()->json([
                'message'=>'kategori tidak ditemukan',

            ],404);
        }

        $category->delete();
        return response()->json([
            'message'=>'kategori berhasil dihapus.',
        ],200);
    }

    // public function frontEndData(Request $request){
    //     $keyword=$request->input('keyword');
    //     $sortBy=$request->input('sort_by','category_name');
    //     $sortType=$request->input('sort_type','asc');

    //     $categories = Categories::query()
    //         ->when($keyword, function ($query, $keyword) {
    //         return $query->where('category_name', 'like', "%{$keyword}%")
    //             ->orWhere('category_description', 'like', "%{$keyword}%");
    //         })
    //         ->orderBy($sortBy ?? 'category_name', $sortType ?? 'asc')
    //         ->paginate(10);
    //     return view('MainPage',compact('categories','sortBy','sortType','keyword'));
    // }
}
