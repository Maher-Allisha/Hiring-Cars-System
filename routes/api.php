<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\SubCategoryController;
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
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categories', [CategoryController::class, 'showCategories']);
    Route::get('/subcategories', [SubCategoryController::class, 'showAllSub']);
    Route::get('/subcategories/{id}', [SubCategoryController::class, 'showSubCategory']);

//    Route::controller(ItemController::class)->group(function (){
//        Route::get('/items','showItems');
//        Route::get('/items/{id}','showItemsID');
//        Route::post('/item/create','create');
//        Route::post('/item/update/{id}','update');
//    });

    Route::post('/logout', [LogoutController::class, 'logout']);
});
