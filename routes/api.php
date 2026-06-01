<?php

use App\Http\Controllers\Api\UserAttendanceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/attendance', [UserAttendanceController::class, 'toggle'])
    ->middleware('auth:sanctum');
