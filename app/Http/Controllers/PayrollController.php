<?php

namespace App\Http\Controllers;

use App\Services\PayrollService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{
    use ApiResponseTrait;

    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        if ($request->user()->hasRole('employee')) {
            $payrolls = $this->payrollService->getUserPayrolls($request->user()->id);
        } else {
            $payrolls = $this->payrollService->getAllPayrolls();
        }
        return $this->sendResponse($payrolls, 'Payrolls retrieved successfully.');
    }

    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string',
            'year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 400);
        }

        $payroll = $this->payrollService->generatePayroll(
            $request->employee_id,
            $request->month,
            $request->year
        );

        return $this->sendResponse($payroll, 'Payroll generated successfully.', 201);
    }

    public function markPaid($id)
    {
        $payroll = $this->payrollService->markAsPaid($id);
        if (!$payroll) {
            return $this->sendError('Payroll not found.');
        }
        return $this->sendResponse($payroll, 'Payroll marked as paid successfully.');
    }
}
