@extends('layouts.app')

@section('title', 'Attendance')
@section('header', 'Attendance Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Attendance Logs</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.attendance.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Manual Entry
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ route('admin.attendance.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Month</label>
                                <select name="month" class="form-control">
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Year</label>
                                <select name="year" class="form-control">
                                    @foreach(range(date('Y'), date('Y')-5) as $y)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Employee</label>
                                <select name="employee_id" class="form-control">
                                    <option value="">All Employees</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ $employee_id == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->first_name }} {{ $emp->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-top: 32px;">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i> Filter</button>
                                <a href="{{ route('admin.reports.attendance.export', request()->all()) }}" class="btn btn-success"><i class="fas fa-file-csv"></i> Export</a>
                            </div>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Status</th>
                            <th>Late?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->date)->toFormattedDateString() }}</td>
                            <td>{{ $row->user->name ?? 'Unknown' }}</td>
                            <td>{{ $row->clock_in ? \Carbon\Carbon::parse($row->clock_in)->format('h:i A') : '-' }}</td>
                            <td>{{ $row->clock_out ? \Carbon\Carbon::parse($row->clock_out)->format('h:i A') : '-' }}</td>
                            <td>
                                @if($row->status == 'present')
                                    <span class="badge badge-success">Present</span>
                                @elseif($row->status == 'absent')
                                    <span class="badge badge-danger">Absent</span>
                                @else
                                    <span class="badge badge-warning">{{ ucfirst($row->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($row->is_late)
                                    <span class="badge badge-danger">Yes</span>
                                @else
                                    <span class="badge badge-success">No</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No attendance records found for this period.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
