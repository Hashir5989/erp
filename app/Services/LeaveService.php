<?php

namespace App\Services;

use App\Interfaces\LeaveRepositoryInterface;

class LeaveService
{
    protected $leaveRepository;

    public function __construct(LeaveRepositoryInterface $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
    }

    public function getAllLeaves()
    {
        return $this->leaveRepository->all();
    }

    public function getUserLeaves($userId)
    {
        return $this->leaveRepository->getByUser($userId);
    }

    public function applyForLeave(array $data)
    {
        return $this->leaveRepository->create($data);
    }

    public function approveLeave($id, $remark = null)
    {
        return $this->leaveRepository->updateStatus($id, 'approved', $remark);
    }

    public function rejectLeave($id, $remark = null)
    {
        return $this->leaveRepository->updateStatus($id, 'rejected', $remark);
    }
}
