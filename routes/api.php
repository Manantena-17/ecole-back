<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\CourseDescriptionController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\Api\PaymentController;

Route::prefix('v1')->group(function () {
    // Publiques
    Route::post('webhooks/payment', [WebhookController::class, 'payment']);
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::get('courses', [CourseController::class, 'index']);
    Route::get('courses/{course}', [CourseController::class, 'show']);
    Route::get('instructors', [InstructorController::class, 'index']);
    Route::get('courses/{course}/description', [CourseDescriptionController::class, 'show']);
    // Protégées (Bearer)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::apiResource('students', StudentController::class);

        Route::post('courses', [CourseController::class, 'store']);
        Route::put('courses/{course}', [CourseController::class, 'update']);
        Route::delete('courses/{course}', [CourseController::class, 'destroy']);
        Route::post('instructors', [InstructorController::class, 'store']);
        Route::put('instructors/{instructor}', [InstructorController::class, 'update']);
        Route::post('courses/{course}/generate-description', [CourseDescriptionController::class, 'generate']);
        Route::post('enrollments/{enrollment}/pay', [PaymentController::class, 'pay']);
        Route::get('enrollments', [EnrollmentController::class, 'index']);
        Route::post('enrollments', [EnrollmentController::class, 'store']);
        Route::patch('enrollments/{enrollment}/complete', [EnrollmentController::class, 'complete']);
    });
});
