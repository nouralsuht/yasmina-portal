<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyPriceController;
use App\Http\Controllers\PropertyAddressController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PolicyReportController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/property/prices', [PropertyPriceController::class, 'index'])
    ->middleware('auth:sanctum');
Route::get('/property/address-from-short', [PropertyAddressController::class, 'show'])
    ->middleware('auth:sanctum');
Route::post('/policies', [PolicyController::class, 'store'])
    ->middleware('auth:sanctum');
Route::post('/policies/{yasminaPolicyId}/refresh-payment', [PolicyController::class, 'refreshPayment'])
    ->whereNumber('yasminaPolicyId')
    ->middleware('auth:sanctum');
Route::get('/policies', [PolicyController::class, 'index'])
    ->middleware('auth:sanctum');
Route::get('/policies/{policy}', [PolicyController::class, 'show'])
    ->whereNumber('policy')
    ->middleware('auth:sanctum');
Route::get('/reports/policies', [PolicyReportController::class, 'index'])
    ->middleware('auth:sanctum');
