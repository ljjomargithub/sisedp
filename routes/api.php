<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\EnrollmentMasterController;
use App\Http\Controllers\API\AuthController;


// Public route
Route::post('/login', [AuthController::class, 'login']);

 

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'me']);

    
    Route::apiResource(
        'enrollmentmaster',
        EnrollmentMasterController::class
    );

    
});
