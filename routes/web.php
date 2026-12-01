<?php

declare(strict_types=1);

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureForumAdmin;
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

Route::get('/login', function () {
    return response()->json(['status' => 'unauthenticated'], 401);
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::prefix('topics')->name('topics.')->group(function () {
    Route::get('/', [TopicController::class, 'index'])->name('index');
    Route::get('/{id}', [TopicController::class, 'show'])
        ->whereNumber('id')->name('show');

    Route::post('/', [TopicController::class, 'store'])
        ->middleware('forum.access')->name('store');

    Route::middleware(['auth', 'forum.access'])->group(function () {
        Route::match(['put', 'patch'], '/{id}', [TopicController::class, 'update'])
            ->whereNumber('id')->name('update');

        Route::delete('/{id}', [TopicController::class, 'destroy'])
            ->whereNumber('id')->name('destroy');
    });
});

Route::apiResource('categories', CategoryController::class)
    ->only(['index', 'show']);

Route::apiResource('posts', PostController::class)
    ->only(['index', 'show']);

Route::apiResource('tags', TagController::class)
    ->only(['index', 'show']);

Route::middleware(['auth', 'forum.access'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('posts', PostController::class)
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('reports', ReportController::class)
        ->only(['store']);

    Route::middleware(EnsureForumAdmin::class)->group(function () {
        Route::apiResource('categories', CategoryController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('tags', TagController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('reports', ReportController::class)
            ->only(['index', 'show', 'update']);

        Route::apiResource('roles', RoleController::class);

        Route::apiResource('users', UserController::class)
            ->only(['index', 'show', 'update']);

        Route::apiResource('admins', AdminController::class)
            ->only(['index', 'show']);
    });
});
