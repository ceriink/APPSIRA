<?php

use App\Http\Controllers\Api\V1\AccountApiController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\GlobalSearchController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('v1')->group(function () {
    Route::get('/me', [AccountApiController::class, 'show'])->name('api.v1.me');
    Route::patch('/me', [AccountApiController::class, 'update'])->name('api.v1.me.update');
    Route::put('/me/password', [AccountApiController::class, 'updatePassword'])->name('api.v1.me.password');

    Route::middleware(['role:admin', 'admin.activity'])->prefix('admin')->group(function () {
        Route::get('/search', GlobalSearchController::class)->name('api.v1.admin.search');
        Route::get('/activity', [ActivityLogController::class, 'index'])->name('api.v1.admin.activity.index');
    });
});
