<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/employee/create', [DashboardController::class, 'create'])->name('employee.create');
    Route::post('/employee', [DashboardController::class, 'store'])->name('employee.store');
    Route::get('/employee/{id}/edit', [DashboardController::class, 'edit'])->name('employee.edit');
    Route::post('/employee/{id}', [DashboardController::class, 'update'])->name('employee.update');
    Route::delete('/employee/{id}', [DashboardController::class, 'destroy'])->name('employee.destroy');

    Route::get('/department', [DepartmentController::class, 'index'])->name('department');
    Route::get('/department/create', [DepartmentController::class, 'create'])->name('department.create');
    Route::post('/department', [DepartmentController::class, 'store'])->name('department.store');
    Route::get('/department/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
    Route::post('/department/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::delete('/department/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');


});