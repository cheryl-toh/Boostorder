<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);

    Route::group(['prefix' => 'product'], function () {
        Route::get('/', [ProductController::class, 'getAll']);
        Route::get('/{id}', [ProductController::class, 'getById']);
    });

    Route::group(['prefix' => 'cart'], function () {
        Route::get('/', [CartController::class, 'getByUser']);
        Route::post('/add', [CartController::class, 'addProduct']);
        Route::post('/remove', [CartController::class, 'removeProduct']);
        Route::post('/update-quantity', [CartController::class, 'updateQuantity']);
    });

    Route::group(['prefix' => 'order'], function () {
        Route::get('/', [OrderController::class, 'getByUser']);
        Route::get('/{orderId}', [OrderController::class, 'getById']);
        Route::post('/checkout', [OrderController::class, 'createOrder']);
        Route::post('/{orderId}/pay', [OrderController::class, 'payOrder']);
    });
});