<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RemoteLogoutController;
use App\Http\Controllers\Api\SessionCheckController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::any('/sso/logout', [RemoteLogoutController::class, 'logout']);
Route::get('/session/check', [SessionCheckController::class, 'check']);
