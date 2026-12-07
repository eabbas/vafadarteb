<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermisionController;
use App\Http\Controllers\ReferralCodeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductLabelsController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CartsController;
use App\Http\Controllers\StaticUserController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\DiscuntCodeController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\SupportInformationController;
use App\Http\Controllers\HeaderSettingController;
use App\Http\Controllers\AddressController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/getFilters', [ProductController::class, 'getFilters']);

Route::post('/uploadImage',[CategoryController::class,'uploadImage']);
Route::post('/uploadImage',[BrandController::class,'uploadImage']);
Route::post('/uploadImage',[ProductController::class,'uploadImage']);

Route::get('/findProduct/{product}', [ProductController::class, 'findProduct']);
Route::get('/product/edit/{product}', [ProductController::class, 'edit']);



Route::post('/cart/store', [CartsController::class, 'store']);
Route::post('/cart/pack/store', [CartsController::class, 'packStore']);
Route::post('/cart/delete', [CartsController::class, 'delete']);
Route::post('/cart/pack/delete', [CartsController::class, 'packDelete']);
Route::post('/cart/update', [CartsController::class, 'update']);
Route::post('/cart/pack/update', [CartsController::class, 'packUpdate']);
Route::post('/cart/showCarts', [CartsController::class, 'showCarts']);
Route::post('/cart/saveOrder', [CartsController::class, 'saveOrder']);

Route::post('/order/store', [OrdersController::class, 'store']);
Route::get('/order/cancelAll/{user}', [OrdersController::class, 'cancelAll']);
Route::get('/order/showItems/{order}', [OrdersController::class, 'showItems']);
Route::post('/order/acceptOrder', [OrdersController::class, 'acceptOrder']);
Route::get('/order/delete/{order}', [OrdersController::class, 'deleteOrder']);