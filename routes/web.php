<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/superadmin/dashboard', function () {
        return view('superadmin.dashboard');
    })->name('superadmin.dashboard');
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/employee/dashboard', function () {
        return view('employe.dashboard');
    })->name('employee.dashboard');

    Route::get('/customer/dashboard', function () {
        return view('user.dashboard');
    })->name('customer.dashboard');
});

// Route::view('admin/dashboard','admin/dashboard');
// Route::view('user/dashboard','user/dashboard');