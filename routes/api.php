<?php

use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\Auth\registerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix("v1/")->middleware("VerifyApiSecret")->group(function(){
    Route::post('register', [registerController::class, 'Register'])->middleware('guest');
    Route::post('login', [loginController::class, 'login'])->middleware('guest');
});
