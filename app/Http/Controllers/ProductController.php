<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use function PHPSTORM_META\map;

class ProductController extends Controller
{
    // list all products
    public function index(): JsonResponse{
        $products=Products::paginate(5);
        if($products->isEmpty()){
            return response()->json([
                'message'=>'products unavailable',
            ], 400);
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
