<?php

use App\Http\Controllers\AuthorityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SessionsController;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/sign-in', [SessionsController::class, 'create'])->name('login');
    Route::post('/sign-in', [SessionsController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/sign-out', [SessionsController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureUserIsActive::class, 'auth.session'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('superadmin')->group(function () {
        Route::post('/authority', [AuthorityController::class, 'authority'])
            ->middleware('can:authority')->name('superadmin.authority');
        Route::get('/authority', [AuthorityController::class, 'authority'])
            ->middleware('can:authority')->name('superadmin.authority');

        Route::post('/user-management', [ProfileController::class, 'index'])
            ->middleware('can:user_management')->name('usermanagement.index');
        Route::get('/user-management', [ProfileController::class, 'index'])
            ->middleware('can:user_management')->name('usermanagement.index');
    });
});
