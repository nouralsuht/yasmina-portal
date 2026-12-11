<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyPriceController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
 
Route::post('login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class ,'logout'])->middleware('auth:sanctum');
Route::get('/property/prices', [PropertyPriceController::class, 'index'])
    ->middleware('auth:sanctum');