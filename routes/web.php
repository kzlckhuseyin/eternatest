<?php

use App\Http\Controllers\LicenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('api/users', [UserController::class, 'index']);
Route::get('api/products', [ProductController::class, 'index']);
Route::get('api/users/{user_id}/licenses', [LicenseController::class, 'licensesByUser']);
Route::post('api/license/buy/{license_id}/{user_id}', [LicenseController::class, 'store']);
