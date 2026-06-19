<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\LoanController;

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

# Login route no auth
Route::post('/v1/login', [AuthController::class, 'login']);

// Protected Routes (Sanctum Authentication Required)
Route::middleware('auth:sanctum')->prefix('/v1')->group(function () {

    # Customer Routes
    Route::get('/customers',[CustomerController::class, 'index']);
    Route::get('/customers/{id}',[CustomerController::class, 'show']);
    Route::post('/customers',[CustomerController::class, 'store']);
    Route::put('/customers/{id}',[CustomerController::class, 'update']);

    # Loan
    Route::get('/loans',[LoanController::class, 'index']);
    Route::post('/loans',[LoanController::class, 'store']);

    # Logout route
    Route::post('/logout', [AuthController::class, 'logout']);
});