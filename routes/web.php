<?php

declare(strict_types=1);

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'application' => 'Web Forum',
        'timestamp' => now(),
    ]);
})->name('health');

Route::prefix('topics')->name('topics.')->group(function () {
    Route::get('/', [TopicController::class, 'index'])
        ->name('index');

    Route::post('/', [TopicController::class, 'store'])
        ->middleware('forum.access')
        ->name('store');

    Route::get('/{id}', [TopicController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');
