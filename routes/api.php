<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::post('register', [RegisterController::class, 'register']);
Route::post('login',[RegisterController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('create',[RegisterController::class,'create']);
    Route::post('view',[RegisterController::class,'view']);
     Route::post('update',[RegisterController::class,'update']);
     Route::delete('delete',[RegisterController::class,'delete']);


});
