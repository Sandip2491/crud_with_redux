<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

// Auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::get('students', [StudentController::class, 'index']); // fetch active students
Route::post('students', [StudentController::class, 'store']); // add student
Route::delete('students/{id}', [StudentController::class, 'destroy']); // hard delete

// Soft delete / restore routes
Route::put('students/{id}/delete', [StudentController::class, 'softDelete']);   // soft delete
Route::put('students/{id}/restore', [StudentController::class, 'restore']);   // restore

// Authenticated routes
Route::group(['middleware' => 'auth:api'], function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);
});
