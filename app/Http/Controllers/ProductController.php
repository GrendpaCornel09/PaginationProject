<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

use function PHPSTORM_META\map;

class ProductController extends Controller
{
    // list all products
    public function index(){
        $products=Products::paginate(5);
        if($products->isEmpty()){
            return response()->json([
                'message'=>'products unavailable',
            ], 200);
        }
        return response()->json([
            'products'=>$products->items(),
            'pagination'=>[
                'current_page'=>$products->currentPage(),
                'last_page'=>$products->lastPage(),
                'per_page'=>$products->perPage(),
                'total'=>$products->total(),
                'next_page_url'=>$products->nextPageUrl(),
                'previous_page_url'=>$products->previousPageUrl(),
            ],
        ], 200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'product_name'=>'required|string|max:50',
            'product_description'=>'nullable|string|max:100',
            'category_id'=>'required|integer|exists:category,id',
            'brand_id'=>'required|integer|exists:brand,id',
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([$errorMessage],422);
        }

        $products=Products::create($request->all());
        return response()->json([
            'message'=>'produk telah berhasil dibuat.',
            'products'=>$products,
        ],201);
    }

    public function show(string $id){
        $product=Products::find($id);
        if($product){
            return response()->json([
                'product'=>$product,
            ],200);
        }else{
            return response()->json([
                'message'=>'Produk tidak ditemukan.',
            ],404);
        }
    }

    public function update(Request $request,string $id){
        $validator=Validator::make($request->all(),[
            'product_name'=>'required|string|max:50',
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([
                $errorMessage
            ],422);
        }

        $product=Products::find($id);
        if(!$product){
            return response()->json([
                'message'=>'produk tidak ditemukan',
            ],404);
        }

        $product->update($request->all());
        return response()->json([
            'message'=>'Produk berhasil diupdate',
        ],200);
    }

    public function destroy(string $id){
        $product=Products::find($id);
        if(!$product){
            return response()->json([
                'message'=>'Produk tidak ditemukan',

            ],404);
        }

        $product->delete();
        return response()->json([
            'message'=>'Produk berhasil dihapus.',
        ],200);
    }

    public function frontEndData(Request $request){
        $keyword=$request->input('keyword');
        $sortBy=$request->input('sort_by','product_name');
        $sortType=$request->input('sort_type','asc');

        $products = Products::query()
            ->when($keyword, function ($query, $keyword) {
            return $query->where('product_name', 'like', "%{$keyword}%")
                ->orWhere('product_description', 'like', "%{$keyword}%");
            })
            ->orderBy($sortBy ?? 'product_name', $sortType ?? 'asc')
            ->paginate(10);
        return view('MainPage',compact('products','sortBy','sortType','keyword'));
    }
}
