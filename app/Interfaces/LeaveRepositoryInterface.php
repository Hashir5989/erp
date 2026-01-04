<?php

namespace App\Interfaces;

interface LeaveRepositoryInterface
{
    public function all();
    public function getByUser($userId);
    public function create(array $data);
    public function updateStatus($id, $status, $remark = null);
    public function find($id);
}
