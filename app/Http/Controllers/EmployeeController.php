<?php

namespace App\Http\Controllers;

use App\Services\EmployeeService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    use ApiResponseTrait;

    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $employees = $this->employeeService->getAllEmployees();
        return $this->sendResponse($employees, 'Employees retrieved successfully.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:employees,company_email',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 400);
        }

        $employee = $this->employeeService->createEmployee($request->all());
        return $this->sendResponse($employee, 'Employee created successfully.', 201);
    }

    public function show($id)
    {
        $employee = $this->employeeService->getEmployeeById($id);
        if (is_null($employee)) {
            return $this->sendError('Employee not found.');
        }
        return $this->sendResponse($employee, 'Employee retrieved successfully.');
    }

    // Other methods (update, destroy) can be implemented similarly
}
