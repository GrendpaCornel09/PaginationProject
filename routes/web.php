<?php

use App\Http\Controllers\ProductController;
use App\Models\Products;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[ProductController::class,'frontEndData'])->name('products.view');
// Route::get('/categories',function(){
//     return View::make('categories-list');
// });
