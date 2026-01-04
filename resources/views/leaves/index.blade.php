@extends('layouts.app')

@section('title', 'Leave Management')
@section('header', 'Leave Applications')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Leaves</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $leave->id }}</td>
                            <td>{{ $leave->user->name }}</td>
                            <td>
                                @if($leave->leave_type == 'wfh')
                                    <span class="badge badge-info">WFH</span>
                                @else
                                    {{ ucfirst($leave->leave_type) }}
                                @endif
                            </td>
                            <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                            <td>
                                <button type="button" class="btn btn-xs btn-outline-secondary" data-toggle="modal" data-target="#viewReasonModal{{ $leave->id }}">
                                    View
                                </button>
                                
                                <!-- Reason Modal -->
                                <div class="modal fade" id="viewReasonModal{{ $leave->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Leave Reason</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>{{ $leave->reason }}</p>
                                                <hr>
                                                <p class="text-muted small">Applied on: {{ $leave->created_at->format('d M Y, h:i A') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($leave->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($leave->status == 'approved')
                                    <span class="badge badge-success">Approved</span>
                                @else
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($leave->status == 'pending')
                                    <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#approveModal{{ $leave->id }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#rejectModal{{ $leave->id }}">
                                        <i class="fas fa-times"></i>
                                    </button>

                                    <!-- Approve Modal -->
                                    <div class="modal fade" id="approveModal{{ $leave->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Approve Leave</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('admin.leaves.updateStatus', $leave->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <input type="hidden" name="status" value="approved">
                                                        <p>Are you sure you want to <strong>APPROVE</strong> this leave for <strong>{{ $leave->user->name }}</strong>?</p>
                                                        <div class="form-group">
                                                            <label>Admin Remarks (Optional)</label>
                                                            <textarea name="admin_remark" class="form-control" rows="2"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success">Approve</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Reject Modal -->
                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reject Leave</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('admin.leaves.updateStatus', $leave->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <input type="hidden" name="status" value="rejected">
                                                        <p>Are you sure you want to <strong>REJECT</strong> this leave?</p>
                                                        <div class="form-group">
                                                            <label>Reason for Rejection (Optional)</label>
                                                            <textarea name="admin_remark" class="form-control" rows="2"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Reject</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small">
                                        {{ $leave->admin_remark ? 'Remark: '.$leave->admin_remark : '-' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No leave applications found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
