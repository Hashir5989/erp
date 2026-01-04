<?php

namespace App\Http\Controllers;

use App\Services\AttendanceService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    use ApiResponseTrait;

    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function sync(Request $request)
    {
        // Expecting valid JSON array of logs
        $validator = Validator::make($request->all(), [
            'logs' => 'required|array',
            'logs.*.user_id' => 'required|exists:users,id',
            'logs.*.timestamp' => 'required|date',
            'logs.*.type' => 'required|in:IN,OUT',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 400);
        }

        $count = $this->attendanceService->syncBiometricData($request->input('logs'));
        return $this->sendResponse(['synced_count' => $count], 'Attendance synced successfully.');
    }
}
