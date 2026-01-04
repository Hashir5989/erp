<?php

namespace App\Repositories;

use App\Interfaces\LeaveRepositoryInterface;
use App\Models\Leave;

class LeaveRepository implements LeaveRepositoryInterface
{
    public function all()
    {
        return Leave::with('user')->orderBy('created_at', 'desc')->get();
    }

    public function getByUser($userId)
    {
        return Leave::where('user_id', $userId)->orderBy('created_at', 'desc')->get();
    }

    public function create(array $data)
    {
        return Leave::create($data);
    }

    public function find($id)
    {
        return Leave::find($id);
    }

    public function updateStatus($id, $status, $remark = null)
    {
        $leave = Leave::find($id);
        if ($leave) {
            $leave->status = $status;
            if ($remark) {
                $leave->admin_remark = $remark;
            }
            $leave->save();
            return $leave;
        }
        return null;
    }
}
