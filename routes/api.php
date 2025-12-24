<?php

use App\Http\Controllers\API;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'v1',

], function () {
    Route::group(['middleware' => 'auth:sanctum'], function () {
        Route::apiResource('posts', API\V1\PostController::class);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

});



