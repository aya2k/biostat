<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WorkshopController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Api\OurProController;

Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {
  Route::get('/me', [AuthController::class, 'me']);
  Route::post('/logout', [AuthController::class, 'logout']);



  Route::apiResource('/workshops', WorkshopController::class);

  Route::apiResource('services', ServiceController::class);

  Route::apiResource('blogs', BlogController::class);

  Route::get('/settings', [SettingController::class, 'index']);
  Route::post('/settings/save', [SettingController::class, 'save']);

  Route::apiResource('reviews', ReviewController::class);

  Route::apiResource('our-pros', OurProController::class);
});


Route::prefix('user')->group(function () {

  Route::apiResource('workshops', WorkshopController::class)
    ->only(['index', 'show']);

  Route::apiResource('services', ServiceController::class)
    ->only(['index', 'show']);

  Route::apiResource('blogs', BlogController::class)
    ->only(['index', 'show']);

  Route::get('/settings', [SettingController::class, 'index']);

  Route::apiResource('reviews', ReviewController::class)
    ->only(['index', 'show']);

  Route::apiResource('our-pros', OurProController::class)
    ->only(['index', 'show']);
});
