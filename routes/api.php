<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\ServiceTypeController;
use App\Http\Controllers\Api\ServiceTeamController;
use App\Http\Controllers\Api\ServiceController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    //statuses
    Route::get('statuses', [StatusController::class, 'index']);
    Route::post('statuses', [StatusController::class, 'store']);
    Route::get('statuses/{status}', [StatusController::class, 'show']);
    Route::put('statuses/{status}', [StatusController::class, 'update']);
    Route::delete('statuses/{status}', [StatusController::class, 'destroy']);
    //service types
    Route::get('service-types', [ServiceTypeController::class, 'index']);
    Route::post('service-types', [ServiceTypeController::class, 'store']);
    Route::get('service-types/{serviceType}', [ServiceTypeController::class, 'show']);
    Route::put('service-types/{serviceType}', [ServiceTypeController::class, 'update']);
    Route::delete('service-types/{serviceType}', [ServiceTypeController::class, 'destroy']);
    //service teams
     Route::get('service-teams', [ServiceTeamController::class, 'index']);
    Route::post('service-teams', [ServiceTeamController::class, 'store']);
    Route::get('service-teams/{serviceTeam}', [ServiceTeamController::class, 'show']);
    Route::put('service-teams/{serviceTeam}', [ServiceTeamController::class, 'update']);
    Route::delete('service-teams/{serviceTeam}', [ServiceTeamController::class, 'destroy']);
    //services
    Route::get('services', [ServiceController::class, 'index']);
    Route::post('services', [ServiceController::class, 'store']);
    Route::get('services/{service}', [ServiceController::class, 'show']);
    Route::put('services/{service}', [ServiceController::class, 'update']);
    Route::delete('services/{service}', [ServiceController::class, 'destroy']);
    Route::patch('services/{service}/status', [ServiceController::class, 'updateStatus']);
});