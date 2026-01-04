<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $employee = $this->employeeService->getEmployeeByUserId(Auth::id());
        
        if (!$employee) {
            // Handle case where user account exists but no employee record
             return redirect()->route('dashboard')->with('error', 'Employee profile not found.');
        }

        return view('employee_portal.profile', compact('employee'));
    }
}
