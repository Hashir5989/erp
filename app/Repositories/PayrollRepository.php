<?php

namespace App\Repositories;

use App\Interfaces\PayrollRepositoryInterface;
use App\Models\Payroll;

class PayrollRepository implements PayrollRepositoryInterface
{
    public function all()
    {
        return Payroll::with('user')->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
    }

    public function getByUser($userId)
    {
        return Payroll::where('user_id', $userId)->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
    }

    public function find($id)
    {
        return Payroll::find($id);
    }

    public function create(array $data)
    {
        return Payroll::create($data);
    }

    public function updateStatus($id, $status)
    {
        $payroll = Payroll::find($id);
        if ($payroll) {
            $payroll->status = $status;
            if ($status === 'paid') {
                $payroll->payment_date = now();
            }
            $payroll->save();
            return $payroll;
        }
        return null;
    }
}
