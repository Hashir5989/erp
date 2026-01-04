<?php

namespace App\Services;

use App\Interfaces\EmployeeRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    protected $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function getAllEmployees()
    {
        return $this->employeeRepository->all();
    }

    public function getEmployeeById($id)
    {
        return $this->employeeRepository->find($id);
    }

    public function createEmployee(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create User first
            $user = User::create([
                'name' => $data['first_name'] . ' ' . $data['last_name'],
                'email' => $data['company_email'],
                'password' => Hash::make('password'), // Default password
            ]);
            $user->assignRole('employee');

            $data['user_id'] = $user->id;
            return $this->employeeRepository->create($data);
        });
    }

    public function updateEmployee($id, array $data)
    {
        return $this->employeeRepository->update($id, $data);
    }

    public function deleteEmployee($id)
    {
        return $this->employeeRepository->delete($id);
    }

    public function getEmployeeByUserId($userId)
    {
        return \App\Models\Employee::where('user_id', $userId)->first();
    }
}
