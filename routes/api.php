<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\Admin;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Editor;
use App\Http\Controllers\Api\V1\CommentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('category', [CategoryController::class, 'index']);
    Route::get('category/{category:slug}/posts', [PostController::class, 'index']);
    Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('category', [Admin\CategoryController::class, 'store']);
        Route::put('category/{category:slug}', [Admin\CategoryController::class, 'update']);
        Route::delete('category/{category:slug}', [Admin\CategoryController::class, 'destroy']);
    });
    Route::prefix('editor')->middleware(['auth:sanctum', 'role:admin/editor'])->group(function () {
        Route::post('category/{category:slug}/posts', [Editor\PostController::class, 'store']);
        Route::put('category/{category:slug}/posts/{post:slug}', [Editor\PostController::class, 'update']);
        Route::delete('category/{category:slug}/posts/{post:slug}', [Editor\PostController::class, 'destroy']);
    });

    Route::middleware(['auth:sanctum', 'role:admin/editor/reader'])->group(function() {
        Route::get('category/{category:slug}/posts/{post:slug}/comments', [CommentController::class, 'index']);
        Route::post('category/{category:slug}/posts/{post:slug}/comments', [CommentController::class, 'store']);
    });
    Route::post('login', LoginController::class );
});
