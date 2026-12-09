<?php

use App\Http\Controllers\AuthorityController;
use App\Http\Controllers\CompaniesController;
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

Route::group(['middleware' => 'guest'], function () {
    Route::get('/guest', [CompaniesController::class, 'guest'])->name('guest');
    Route::get('/guest/company/{id}', [CompaniesController::class, 'guestUserInfo'])->name('guest.company');
    Route::get('/sign-in', [SessionsController::class, 'create'])->name('login');
    Route::post('/sign-in', [SessionsController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/sign-out', [SessionsController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureUserIsActive::class, 'auth.session'])->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('authority')->group(function () {
        Route::post('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::post('/guest-admin', [CompaniesController::class, 'guestAdmin'])->name('guest-admin.index');
        Route::get('/guest-admin', [CompaniesController::class, 'guestAdmin'])->name('guest-admin.index');
        Route::post('/guest-admin/companies/{id}', [CompaniesController::class, 'guestPerCompanies'])->name('guest-admin.company');
        Route::get('/guest-admin/companies/{id}', [CompaniesController::class, 'guestPerCompanies'])->name('guest-admin.company');

        Route::prefix('superadmin')->group(function () {
            Route::post('/authority', [AuthorityController::class, 'authority'])->name('superadmin.authority');
            Route::get('/authority', [AuthorityController::class, 'authority'])->name('superadmin.authority');

            Route::post('/user-management', [ProfileController::class, 'index'])->name('usermanagement.index');
            Route::get('/user-management', [ProfileController::class, 'index'])->name('usermanagement.index');
        });
    });
});
