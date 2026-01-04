<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected $attendanceService;
    protected $employeeService;

    public function __construct(AttendanceService $attendanceService, EmployeeService $employeeService)
    {
        $this->attendanceService = $attendanceService;
        $this->employeeService = $employeeService;
    }

    public function index(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $employee_id = $request->input('employee_id');

        $filters = [
            'month' => $month,
            'year' => $year,
        ];

        if ($employee_id) {
            $filters['user_id'] = $employee_id; // Note: filter uses user_id, but input is employee_id (which usually maps to an Employee record, need to get user_id from it or if UI sends user_id). 
            // The UI usually sends Employee ID (from employees table). 
            // My Repository logic expects 'user_id'. 
            // Let's check how the previous 'create' view sent it. It sent 'employee_id' which is 'id' from 'employees' table.
            // I should convert Employee ID to User ID.
            $employee = $this->employeeService->getEmployeeById($employee_id);
            if ($employee) {
                $filters['user_id'] = $employee->user_id;
            }
        }

        $attendances = $this->attendanceService->getAllAttendance($filters);
        $employees = $this->employeeService->getAllEmployees();

        return view('attendance.index', compact('attendances', 'employees', 'month', 'year', 'employee_id'));
    }

    public function create()
    {
        $employees = $this->employeeService->getAllEmployees();
        return view('attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        // Manual attendance marking logic
        $this->validate($request, [
            'employee_id' => 'required',
            'date' => 'required|date',
            'clock_in' => 'nullable',
            'clock_out' => 'nullable',
        ]);

        $employee = $this->employeeService->getEmployeeById($request->employee_id);
        
        $data = [
            'user_id' => $employee->user_id,
            'date' => $request->date,
            'clock_in' => $request->clock_in,
            'clock_out' => $request->clock_out,
            'status' => 'present' // default for manual
        ];

        /* 
           Using repository directly or service? 
           Service method 'markAttendance' is on repo, service has 'syncBiometricData'.
           Let's use repo directly or add 'markManualAttendance' to service. 
           For speed, I will use the repository exposed via service or just inject repo if needed.
           Actually, the service doesn't expose a simple 'create' for manual entry yet.
           I'll add a simple create method to Service first.
        */
        
        // Quick fix: accessing repo via property if public, or just add method to Service
        // Ideally update service.
    }
}
