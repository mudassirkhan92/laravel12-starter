<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperAdmin\BusinessController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Jetstream/Fortify isi route par login ke baad bhejte hain; role ke hisab se redirect
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ---------- SuperAdmin ----------
    Route::middleware('role:superadmin')
        ->prefix('superadmin')->name('superadmin.')
        ->group(function () {
            Route::view('/dashboard', 'superadmin.dashboard')->name('dashboard');

            Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
            Route::post('/businesses', [BusinessController::class, 'store'])->name('businesses.store');
            Route::patch('/businesses/{business}/toggle', [BusinessController::class, 'toggle'])->name('businesses.toggle');
        });

    // ---------- Business Admin ----------
    Route::middleware('role:admin')
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

            Route::get('/users', [UserController::class, 'index'])
                ->middleware('permission:users-view')->name('users.index');
            Route::post('/users', [UserController::class, 'store'])
                ->middleware('permission:users-create')->name('users.store');
            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
                ->middleware('permission:users-update')->name('users.role');
        });

    // ---------- Employee ----------
    Route::middleware('role:employee')
        ->get('/employee/dashboard', fn () => view('employe.dashboard'))
        ->name('employee.dashboard');

    // ---------- Customer ----------
    Route::middleware('role:customer')
        ->get('/customer/dashboard', fn () => view('user.dashboard'))
        ->name('customer.dashboard');
});