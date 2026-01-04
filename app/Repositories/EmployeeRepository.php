<?php

namespace App\Repositories;

use App\Interfaces\EmployeeRepositoryInterface;
use App\Models\Employee;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function all()
    {
        return Employee::with('user')->get();
    }

    public function find($id)
    {
        return Employee::with('user')->find($id);
    }

    public function create(array $data)
    {
        return Employee::create($data);
    }

    public function update($id, array $data)
    {
        $employee = Employee::find($id);
        if ($employee) {
            $employee->update($data);
            return $employee;
        }
        return null;
    }

    public function delete($id)
    {
        $employee = Employee::find($id);
        if ($employee) {
            return $employee->delete();
        }
        return false;
    }
}
