<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LeaveService;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    protected $leaveService;
    protected $employeeService;

    public function __construct(LeaveService $leaveService, EmployeeService $employeeService)
    {
        $this->leaveService = $leaveService;
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        // Admin views all leaves
        $leaves = $this->leaveService->getAllLeaves();
        return view('leaves.index', compact('leaves'));
    }

    public function updateStatus(Request $request, $id)
    {
        $this->validate($request, [
            'status' => 'required|in:approved,rejected',
            'admin_remark' => 'nullable|string'
        ]);

        if ($request->status == 'approved') {
            $leave = $this->leaveService->approveLeave($id, $request->admin_remark);
        } else {
            $leave = $this->leaveService->rejectLeave($id, $request->admin_remark);
        }

        if ($leave) {
            $leave->user->notify(new \App\Notifications\LeaveStatusNotification($leave, $request->status));
        }

        return redirect()->route('admin.leaves.index')->with('success', 'Leave status updated.');
    }
}
