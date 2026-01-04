<?php

namespace App\Http\Controllers;

use App\Services\LeaveService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    use ApiResponseTrait;

    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index(Request $request)
    {
        if ($request->user()->hasRole('employee')) {
            $leaves = $this->leaveService->getUserLeaves($request->user()->id);
        } else {
            $leaves = $this->leaveService->getAllLeaves();
        }
        return $this->sendResponse($leaves, 'Leaves retrieved successfully.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 400);
        }

        $data = $request->all();
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        $leave = $this->leaveService->applyForLeave($data);
        return $this->sendResponse($leave, 'Leave applied successfully.', 201);
    }

    public function updateStatus(Request $request, $id)
    {
        // Only Admin or HR should be able to approve/reject
        // Ideally handled by Policy/Middleware
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'admin_remark' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors()->toArray(), 400);
        }

        if ($request->status === 'approved') {
            $leave = $this->leaveService->approveLeave($id, $request->admin_remark);
        } else {
            $leave = $this->leaveService->rejectLeave($id, $request->admin_remark);
        }

        if (!$leave) {
            return $this->sendError('Leave not found.');
        }

        return $this->sendResponse($leave, 'Leave status updated successfully.');
    }
}
