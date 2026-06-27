<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\ItineraryController;
use App\Http\Controllers\Api\V1\PlaceController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\EventController as AdminEventController;
use App\Http\Controllers\Api\V1\Admin\ItineraryController as AdminItineraryController;
use App\Http\Controllers\Api\V1\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Api\V1\Admin\ReviewController as AdminReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('api.version'))->group(function (): void {
    Route::get('/', StatusController::class);
    Route::get('/health', StatusController::class);

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::apiResource('places', PlaceController::class)->only(['index', 'show']);
    Route::apiResource('events', EventController::class)->only(['index', 'show']);
    Route::apiResource('itineraries', ItineraryController::class)->only(['index', 'show']);

    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/places/{place:slug}/reviews', [ReviewController::class, 'store'])
        ->middleware('auth:sanctum');

    Route::middleware(['auth:sanctum', 'admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::apiResource('categories', AdminCategoryController::class);
            Route::apiResource('places', AdminPlaceController::class);
            Route::apiResource('events', AdminEventController::class);
            Route::apiResource('itineraries', AdminItineraryController::class);

            Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
            Route::patch('/reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
            Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        });
});
