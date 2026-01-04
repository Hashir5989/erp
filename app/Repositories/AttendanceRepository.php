<?php

namespace App\Repositories;

use App\Interfaces\AttendanceRepositoryInterface;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    public function getAttendanceByUser($userId, $month, $year)
    {
        return Attendance::where('user_id', $userId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();
    }

    public function getAllAttendance($filters = [])
    {
        $query = Attendance::with('user');

        if (isset($filters['month']) && isset($filters['year'])) {
            $query->whereMonth('date', $filters['month'])
                  ->whereYear('date', $filters['year']);
        } elseif (isset($filters['date'])) {
            $query->whereDate('date', $filters['date']);
        } else {
            // Default to current month if no specific filter
            $query->whereMonth('date', Carbon::now()->month)
                  ->whereYear('date', Carbon::now()->year);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('date', 'desc')->get();
    }

    public function findByDate($userId, $date)
    {
        return Attendance::where('user_id', $userId)->where('date', $date)->first();
    }

    public function markAttendance($data)
    {
        return Attendance::updateOrCreate(
            ['user_id' => $data['user_id'], 'date' => $data['date']],
            $data
        );
    }
}
