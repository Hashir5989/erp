<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->hasRole(['admin', 'hr'])) {
            // Admin/HR Data
            $data['total_employees'] = Employee::count();
            $data['present_today'] = Attendance::whereDate('date', Carbon::today())->count();
            $data['pending_leaves'] = Leave::where('status', 'pending')->count();
        } else {
            // Employee Data
            $data['my_attendance'] = Attendance::where('user_id', $user->id)
                                        ->whereDate('date', Carbon::today())
                                        ->first();
            
            // Just getting latest pending or recent leave for now
            $data['recent_leave'] = Leave::where('user_id', $user->id)
                                        ->orderBy('created_at', 'desc')
                                        ->first();
            
            $data['latest_pay'] = Payroll::where('user_id', $user->id)
                                        ->orderBy('created_at', 'desc')
                                        ->first();
        }

        return view('dashboard', compact('data'));
    }
}
