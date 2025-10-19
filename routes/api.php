<?php

use App\Http\Controllers\BackupController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;
use App\Http\Controllers\MultistoreController;
use App\Http\Controllers\PermistionsController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
     
      Route::resource('/users', userController::class);
      Route::resource('/permistions', PermistionsController::class);
      Route::resource('/multistore', MultistoreController::class);
      Route::resource('/backup', BackupController::class);
      
  });

Route::post('/login', [userController::class, 'login']);
Route::post('/register', [userController::class, 'register']);