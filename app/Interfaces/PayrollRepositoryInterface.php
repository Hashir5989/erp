<?php

namespace App\Interfaces;

interface PayrollRepositoryInterface
{
    public function all();
    public function getByUser($userId);
    public function find($id);
    public function create(array $data);
    public function updateStatus($id, $status);
}
