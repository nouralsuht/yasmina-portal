<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/health',function ()
{
    return response()->json(['status' =>'ok']) ;
});
Route::get('/nour',function()
{
    return response()->json(['name' =>'Nour jamal Alsuht']);
});
Route::post('login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class ,'logout'])->middleware('auth:sanctum');