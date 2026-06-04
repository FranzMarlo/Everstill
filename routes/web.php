<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevotionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/dashboard/user', [DashboardController::class, 'user'])->name('dashboard.user');


    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/devotions', [DevotionController::class, 'index'])->name('devotions');
        Route::get('/devotions/create', [DevotionController::class, 'create'])->name('devotions.create');
        Route::post('/devotions', [DevotionController::class, 'store'])->name('devotions.store');
        Route::get('/profile', [DashboardController::class, 'userProfile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/devotions', [AdminController::class, 'devotions'])->name('devotions');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');

        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');

        Route::get('/devotions/{id}/edit', [AdminController::class, 'editDevotion'])->name('devotions.edit');
        Route::put('/devotions/{id}', [AdminController::class, 'updateDevotion'])->name('devotions.update');
        Route::delete('/devotions/{id}', [AdminController::class, 'destroyDevotion'])->name('devotions.destroy');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('user.profile.update');
    });
});


Route::resource('devotions', DevotionController::class);
