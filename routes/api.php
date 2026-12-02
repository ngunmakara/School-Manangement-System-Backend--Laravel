<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/students/summary', [StudentController::class, 'summary']);
Route::apiResource('/students', StudentController::class);
Route::apiResource('/teachers', TeacherController::class);
Route::apiResource('/departments', DepartmentController::class);
