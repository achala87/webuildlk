<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrganizationReviewController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Admin panel at /admin (replaces the EasyPanel package). Only logged-in
| users with is_superuser = 1 can reach these routes.
|
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');

        Route::resource('articles', ArticleController::class)->except('show');

        Route::resource('organization-reviews', OrganizationReviewController::class)
            ->only(['index', 'edit', 'update', 'destroy'])
            ->parameters(['organization-reviews' => 'review']);

        Route::get('users', [UserController::class, 'index'])->name('users.index');
    });
