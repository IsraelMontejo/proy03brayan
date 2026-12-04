<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('forgot-password', [PasswordController::class, 'request'])->name('password.request');
    Route::post('forgot-password', [PasswordController::class, 'email'])->name('password.email');
    Route::get('reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('reset-password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:admin')->group(function () {
        Route::get('classifications/export', [ClassificationController::class, 'export'])->name('classifications.export');
        Route::post('classifications/import', [ClassificationController::class, 'import'])->name('classifications.import');
        Route::resource('classifications', ClassificationController::class)->except('show');
    });

    // === MÓDULOS (Parte 2): aquí iran las rutas de cada módulo :v ===
    Route::resource('customers', CustomerController::class)->except('show')->middleware('role:admin,user');
    Route::resource('suppliers', SupplierController::class)->except('show')->middleware('role:admin');
    Route::resource('employees', EmployeeController::class)->except('show')->middleware('role:admin');
    Route::resource('expenses', ExpenseController::class)->except('show')->middleware('role:admin,user');

});
