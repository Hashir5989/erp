<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'role:admin|hr'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('employees', \App\Http\Controllers\Admin\EmployeeController::class);
    Route::resource('attendance', \App\Http\Controllers\Admin\AttendanceController::class)->only(['index', 'create', 'store']);
    
    Route::get('leaves', [\App\Http\Controllers\Admin\LeaveController::class, 'index'])->name('leaves.index');
    Route::put('leaves/{id}', [\App\Http\Controllers\Admin\LeaveController::class, 'updateStatus'])->name('leaves.updateStatus');

    Route::resource('payrolls', \App\Http\Controllers\Admin\PayrollController::class)->only(['index', 'create', 'store']);
    Route::put('payrolls/{id}/paid', [\App\Http\Controllers\Admin\PayrollController::class, 'markPaid'])->name('payrolls.markPaid');

    Route::get('reports/attendance/export', [\App\Http\Controllers\Admin\ReportController::class, 'attendanceExport'])->name('reports.attendance.export');
    Route::get('reports/payroll/export', [\App\Http\Controllers\Admin\ReportController::class, 'payrollExport'])->name('reports.payroll.export');

    Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'verified'])->prefix('portal')->name('employee.')->group(function () {
    Route::get('profile', [\App\Http\Controllers\Employee\ProfileController::class, 'index'])->name('profile');
    Route::get('attendance', [\App\Http\Controllers\Employee\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [\App\Http\Controllers\Employee\AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('leaves', [\App\Http\Controllers\Employee\LeaveController::class, 'index'])->name('leaves.index');
    Route::get('leaves/create', [\App\Http\Controllers\Employee\LeaveController::class, 'create'])->name('leaves.create');
    Route::post('leaves', [\App\Http\Controllers\Employee\LeaveController::class, 'store'])->name('leaves.store');
});

Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
