<?php

use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBrandLogoController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmployeeController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\Invitation\Admin\InvitationAdminAuthController;
use App\Http\Controllers\Invitation\Admin\InvitationAdminDashboardController;
use App\Http\Controllers\Invitation\Admin\InvitationAdminEmployeeController;
use App\Http\Controllers\Invitation\Admin\InvitationAdminLogController;
use App\Http\Controllers\Invitation\Admin\InvitationAdminMeetingTypeController;
use App\Http\Controllers\Invitation\InvitationPortalController;
use Illuminate\Support\Facades\Route;

// Employee Portal Routes
Route::get('/', [EmployeePortalController::class, 'index'])->name('employee.verify');
Route::get('/brand-logos/{brandLogo}/image', [EmployeePortalController::class, 'showBrandLogo'])->name('brand-logos.image');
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

        Route::post('/brand-logos', [AdminBrandLogoController::class, 'store'])->name('brand-logos.store');
        Route::patch('/brand-logos/{brandLogo}/toggle-status', [AdminBrandLogoController::class, 'toggleStatus'])
            ->name('brand-logos.toggle-status');
        Route::delete('/brand-logos/{brandLogo}', [AdminBrandLogoController::class, 'destroy'])
            ->name('brand-logos.destroy');

        Route::get('/logs/export', [AdminActivityLogController::class, 'export'])->name('logs.export');
        Route::get('/logs/{activityLog}/image', [AdminActivityLogController::class, 'showImage'])->name('logs.image');
    });
});

// Invitation Portal Routes (Separate Employee & Admin Login and Panels)
Route::prefix('invitation')->name('invitation.')->group(function () {
    Route::get('/', [InvitationPortalController::class, 'index'])->name('verify');
    Route::post('/verify', [InvitationPortalController::class, 'verify'])
        ->middleware('throttle:invitation-employee-verify')
        ->name('verify.submit');
    Route::post('/logout', [InvitationPortalController::class, 'logout'])->name('logout');

    Route::middleware('active.invitation.employee')->group(function () {
        Route::get('/panel', [InvitationPortalController::class, 'panel'])->name('panel');
        Route::post('/panel/log', [InvitationPortalController::class, 'storeInvitation'])->name('panel.store');
        Route::get('/panel/my-images/{invitation}', [InvitationPortalController::class, 'showMyImage'])->name('my-image');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [InvitationAdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [InvitationAdminAuthController::class, 'login'])->name('login.submit');

        Route::middleware('invitation.admin')->group(function () {
            Route::post('/logout', [InvitationAdminAuthController::class, 'logout'])->name('logout');
            Route::get('/', [InvitationAdminDashboardController::class, 'index'])->name('dashboard');

            Route::post('/employees', [InvitationAdminEmployeeController::class, 'store'])->name('employees.store');
            Route::patch('/employees/{employee}/toggle-status', [InvitationAdminEmployeeController::class, 'toggleStatus'])
                ->name('employees.toggle-status');

            Route::post('/meeting-types', [InvitationAdminMeetingTypeController::class, 'store'])->name('meeting-types.store');
            Route::put('/meeting-types/{meetingType}', [InvitationAdminMeetingTypeController::class, 'update'])->name('meeting-types.update');
            Route::patch('/meeting-types/{meetingType}/toggle-status', [InvitationAdminMeetingTypeController::class, 'toggleStatus'])
                ->name('meeting-types.toggle-status');
            Route::delete('/meeting-types/{meetingType}', [InvitationAdminMeetingTypeController::class, 'destroy'])
                ->name('meeting-types.destroy');

            Route::get('/logs/export', [InvitationAdminLogController::class, 'export'])->name('logs.export');
            Route::get('/logs/{invitation}/image', [InvitationAdminLogController::class, 'showImage'])->name('logs.image');
        });
    });
});
