<?php

use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmployeeController;
use App\Http\Controllers\EmployeePortalController;
use Illuminate\Support\Facades\Route;

// Employee Portal Routes
Route::get('/', [EmployeePortalController::class, 'index'])->name('employee.verify');
Route::post('/verify-employee', [EmployeePortalController::class, 'verify'])
    ->middleware('throttle:employee-verify')
    ->name('employee.verify.submit');
Route::post('/employee/logout', [EmployeePortalController::class, 'logout'])->name('employee.logout');

Route::middleware('active.employee')->group(function () {
    Route::get('/generate', [EmployeePortalController::class, 'generate'])->name('employee.generate');
    Route::post('/generate/log', [EmployeePortalController::class, 'logActivity'])->name('employee.generate.log');
    Route::get('/generate/my-images/{activityLog}', [EmployeePortalController::class, 'showMyImage'])->name('employee.my-image');
});

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin.timeout'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::post('/employees', [AdminEmployeeController::class, 'store'])->name('employees.store');
        Route::patch('/employees/{employee}/toggle-status', [AdminEmployeeController::class, 'toggleStatus'])
            ->name('employees.toggle-status');

        Route::get('/logs/export', [AdminActivityLogController::class, 'export'])->name('logs.export');
        Route::get('/logs/{activityLog}/image', [AdminActivityLogController::class, 'showImage'])->name('logs.image');
    });
});
