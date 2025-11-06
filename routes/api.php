<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandsController;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use function PHPSTORM_META\map;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::post('/register',[AuthController::class,'register']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function(){
    // API resource routes
    Route::apiResource('products',ProductController::class);
    Route::apiResource('categories',CategoriesController::class);
    Route::apiResource('brands',BrandsController::class);

    Route::post('/logout',[AuthController::class,'logout']);

    Route::get('/user',function(Request $request){
        return $request->user();
    });
    Route::get('/dashboard',function(){
        return response()->json([
            'message'=>'dashboard data',
            'user'=>auth()->user(),
            'stats'=>[
                'total_products'=>\App\Models\Products::count(),
                'total_categories'=>\App\Models\Categories::count(),
                'total_brands'=>\App\Models\Brands::count(),
            ],
            'timestamp'=>now(),
        ]);
    });
});
