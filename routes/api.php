<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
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

Route::middleware('auth:sanctum')->group( function() {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/update-product/{id}', [ProductController::class, 'update']);
    Route::post('/create-product', [ProductController::class, 'store']);
    Route::delete('/delete-product/{id}', [ProductController::class, 'destroy']);
    Route::put('/update-category/{id}', [CategoryController::class, 'update']);
    Route::post('/create-category', [CategoryController::class, 'store']);
    Route::delete('/delete-category/{id}', [CategoryController::class, 'destroy']);
    Route::post('/logout', [AuthController::class, 'logout']);

});
Route::get('/product', [ProductController::class, 'index']);
Route::get ('/product/{id}', [ProductController::class, 'show']);
Route::get('/category', [CategoryController::class, 'index']);
Route::get('/category/{id}', [CategoryController::class, 'show']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);