<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\LeaveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index()
    {
        $leaves = $this->leaveService->getUserLeaves(Auth::id());
        
        // Calculate balance (Placeholder logic)
        $totalLeaves = 20; // Example yearly quota
        $usedLeaves = $leaves->where('status', 'approved')->count(); // Simply counting days/records
        $balance = $totalLeaves - $usedLeaves;

        return view('employee_portal.leaves', compact('leaves', 'balance', 'totalLeaves', 'usedLeaves'));
    }

    public function create()
    {
        return view('employee_portal.apply_leave');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'leave_type' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        $this->leaveService->applyForLeave($data);

        return redirect()->route('employee.leaves.index')->with('success', 'Leave applied successfully.');
    }
}
