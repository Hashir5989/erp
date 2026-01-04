<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $filters = [
            'user_id' => Auth::id(),
            'month' => $month,
            'year' => $year
        ];

        $attendances = $this->attendanceService->getAllAttendance($filters);
        $todayAttendance = $this->attendanceService->getTodayAttendance(Auth::id());

        return view('employee_portal.attendance', compact('attendances', 'month', 'year', 'todayAttendance'));
    }

    public function store(Request $request)
    {
        $request->validate(['type' => 'required|in:in,out']);
        
        $this->attendanceService->markSelfAttendance(Auth::id(), $request->type);

        $message = $request->type == 'in' ? 'Clocked In Successfully' : 'Clocked Out Successfully';
        return redirect()->back()->with('success', $message);
    }
}
