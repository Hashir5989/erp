<?php

namespace App\Interfaces;

interface AttendanceRepositoryInterface
{
    public function getAttendanceByUser($userId, $month, $year);
    public function getAllAttendance($filters = []);
    public function markAttendance($data);
    public function findByDate($userId, $date);
}
