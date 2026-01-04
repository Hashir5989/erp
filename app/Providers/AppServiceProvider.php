<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Interfaces\EmployeeRepositoryInterface::class,
            \App\Repositories\EmployeeRepository::class
        );
        $this->app->bind(
            \App\Interfaces\AttendanceRepositoryInterface::class,
            \App\Repositories\AttendanceRepository::class
        );
        $this->app->bind(
            \App\Interfaces\LeaveRepositoryInterface::class,
            \App\Repositories\LeaveRepository::class
        );
        $this->app->bind(
            \App\Interfaces\PayrollRepositoryInterface::class,
            \App\Repositories\PayrollRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Employee::observe(\App\Observers\AuditObserver::class);
        \App\Models\Attendance::observe(\App\Observers\AuditObserver::class);
        \App\Models\Leave::observe(\App\Observers\AuditObserver::class);
        \App\Models\Payroll::observe(\App\Observers\AuditObserver::class);
    }
}
