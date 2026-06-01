<?php

use App\Http\Controllers\Web\AttendancePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendancePageController::class, 'index'])->name('attendance.index');
