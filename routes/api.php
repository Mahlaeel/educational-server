<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// sanctum routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/addOrder', [OrderController::class, 'store']);
});
//end sanctum routes

// tenant routes
Route::middleware(['tenant'])->group(function () {
    Route::post('/login', [AuthController::class, 'loginInstitute']);
    Route::get('categories', [CategoryController::class, 'index']);
});
//end tenant routes

// start the auth student routes
Route::post('/student/register', [StudentAuthController::class, 'studentRegister']);
Route::post('/student/login', [StudentAuthController::class, 'loginStudent']);

Route::post('/student/verify', [StudentAuthController::class, 'verifyOtp']);
Route::post('/student/resend', [StudentAuthController::class, 'resendOtp']);

// end the auth student routes

//auth sanctum and tenant routes
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::get('/students', [StudentController::class, 'index']);
    Route::post('/addStudent', [StudentController::class, 'store']);
    Route::delete('/deleteStudent/{id}', [StudentController::class, 'destroy']);
    Route::get('/student/{id}', [StudentController::class, 'show']);
    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::get('/teacher/{id}', [TeacherController::class, 'show']);
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/updateOrder/{id}', [OrderController::class, 'update']);
    Route::delete('/deleteOrder/{id}', [OrderController::class, 'destroy']);
});
// end auth sanctum and tenant routes


Route::get('students/categories', [CategoryController::class, 'index']);
