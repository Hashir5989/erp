<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('employees', EmployeeController::class);
    Route::post('attendance/sync', [AttendanceController::class, 'sync']);
    
    Route::apiResource('leaves', LeaveController::class);
    Route::put('leaves/{id}/status', [LeaveController::class, 'updateStatus']);

    Route::apiResource('payrolls', PayrollController::class);
    Route::post('payrolls/generate', [PayrollController::class, 'generate']);
    Route::put('payrolls/{id}/paid', [PayrollController::class, 'markPaid']);
});
