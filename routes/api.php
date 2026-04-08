<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::controller(UserController::class)->group(function(){
     Route::post('/auth/register','register');
     Route::post('/auth/login','Login');
});
Route::middleware('auth::api')->group(function(){
    Route::controller(UserController::class)->group(function(){
        Route::get('/auth/logout','Logout');
    });
});
Route::middleware('role:1')->group(function(){
   Route::controller(ProductController::class)->group(function(){
        Route::post('/product/addproduct','Addproduct');
        Route::put('/product/updateproduct/{id}','Updateproduct');
        Route::delete('/product/deleteproduct/{id}','Deleteproduct');
        Route::get('/product/detail={id}','Detailproduct');
   });
});
Route::controller(ProductController::class)->group(function(){
      Route::get('/product/products','getProductAll');
      Route::get('/product/searchproduct/{name}','Searchproduct');
});
Route::controller(OrderController::class)->group(function () {
    Route::post('/orders', 'store'); 
});
