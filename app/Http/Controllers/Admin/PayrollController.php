<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PayrollService;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    protected $payrollService;
    protected $employeeService;

    public function __construct(PayrollService $payrollService, EmployeeService $employeeService)
    {
        $this->payrollService = $payrollService;
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $payrolls = $this->payrollService->getAllPayrolls();
        return view('payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = $this->employeeService->getAllEmployees();
        return view('payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'employee_id' => 'required',
            'month' => 'required',
            'year' => 'required'
        ]);

        $this->payrollService->generatePayroll($request->employee_id, $request->month, $request->year);
        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll generated successfully.');
    }

    public function markPaid($id)
    {
        $this->payrollService->markAsPaid($id);
        return redirect()->route('admin.payrolls.index')->with('success', 'Marked as paid.');
    }
}
