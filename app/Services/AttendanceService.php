<?php

namespace App\Services;

use App\Interfaces\AttendanceRepositoryInterface;
use Carbon\Carbon;

class AttendanceService
{
    protected $attendanceRepository;

    public function __construct(AttendanceRepositoryInterface $attendanceRepository)
    {
        $this->attendanceRepository = $attendanceRepository;
    }

    public function syncBiometricData(array $logs)
    {
        $syncedCount = 0;
        foreach ($logs as $log) {
            $date = Carbon::parse($log['timestamp'])->toDateString();
            $time = Carbon::parse($log['timestamp'])->toTimeString();
            
            $data = [
                'user_id' => $log['user_id'],
                'date' => $date,
            ];

            if ($log['type'] == 'IN') {
                $data['clock_in'] = $time;
                $data['clock_in_ip'] = $log['ip'] ?? null;
            } elseif ($log['type'] == 'OUT') {
                $data['clock_out'] = $time;
                $data['clock_out_ip'] = $log['ip'] ?? null;
            }

            $data['status'] = 'present';
            $this->attendanceRepository->markAttendance($data);
            $syncedCount++;
        }
        return $syncedCount;
    }

    public function getEmployeeAttendance($userId, $month, $year)
    {
        return $this->attendanceRepository->getAttendanceByUser($userId, $month, $year);
    }

    public function getAllAttendance($filters)
    {
        return $this->attendanceRepository->getAllAttendance($filters);
    }

    public function markSelfAttendance($userId, $type)
    {
        $date = Carbon::now()->toDateString();
        $time = Carbon::now()->toTimeString();
        $ip = request()->ip();

        $data = [
            'user_id' => $userId,
            'date' => $date,
            'status' => 'present',
        ];

        if ($type === 'in') {
            $data['clock_in'] = $time;
            $data['clock_in_ip'] = $ip;
        } elseif ($type === 'out') {
            $data['clock_out'] = $time;
            $data['clock_out_ip'] = $ip;
            
            // Calculate total hours if needed (simple placeholder)
            // $attendance = $this->attendanceRepository->findByDate($userId, $date);
            // logic to diff times...
        }

        return $this->attendanceRepository->markAttendance($data);
    }

    public function getTodayAttendance($userId)
    {
        return $this->attendanceRepository->findByDate($userId, Carbon::now()->toDateString());
    }
}
