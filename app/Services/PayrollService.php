<?php

namespace App\Services;

use App\Interfaces\PayrollRepositoryInterface;
use App\Interfaces\EmployeeRepositoryInterface;
use App\Interfaces\AttendanceRepositoryInterface;

class PayrollService
{
    protected $payrollRepository;
    protected $employeeRepository;

    public function __construct(PayrollRepositoryInterface $payrollRepository, EmployeeRepositoryInterface $employeeRepository)
    {
        $this->payrollRepository = $payrollRepository;
        $this->employeeRepository = $employeeRepository;
    }

    public function getAllPayrolls()
    {
        return $this->payrollRepository->all();
    }

    public function getUserPayrolls($userId)
    {
        return $this->payrollRepository->getByUser($userId);
    }

    public function generatePayroll($employeeId, $month, $year)
    {
        $employee = $this->employeeRepository->find($employeeId);
        
        // Simple calculation logic (placeholder for real complexity)
        $basicSalary = $employee->basic_salary;
        $allowances = 0; // Retrieve from allowances table if exists
        $deductions = 0; // Retrieve from deductions table if exists

        // Basic calculation
        $netSalary = $basicSalary + $allowances - $deductions;

        $data = [
            'user_id' => $employee->user_id,
            'month' => $month,
            'year' => $year,
            'basic_salary' => $basicSalary,
            'total_allowance' => $allowances,
            'total_deduction' => $deductions,
            'net_salary' => $netSalary,
            'status' => 'pending'
        ];

        return $this->payrollRepository->create($data);
    }

    public function markAsPaid($id)
    {
        return $this->payrollRepository->updateStatus($id, 'paid');
    }
}
