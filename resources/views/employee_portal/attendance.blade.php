@extends('layouts.app')

@section('title', 'My Attendance')
@section('header', 'My Attendance Logs')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Mark Attendance for {{ \Carbon\Carbon::now()->toFormattedDateString() }}</h3>
            </div>
            <div class="card-body text-center">
                @if(!$todayAttendance || !$todayAttendance->clock_in)
                    <form action="{{ route('employee.attendance.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="in">
                        <button type="submit" class="btn btn-lg btn-success">
                            <i class="fas fa-sign-in-alt"></i> Clock In
                        </button>
                    </form>
                @elseif(!$todayAttendance->clock_out)
                    <div class="alert alert-info">
                        Clocked In at: {{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') }}
                    </div>
                    <form action="{{ route('employee.attendance.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="out">
                        <button type="submit" class="btn btn-lg btn-danger">
                            <i class="fas fa-sign-out-alt"></i> Clock Out
                        </button>
                    </form>
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Attendance Completed for Today. <br>
                        In: {{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') }} | 
                        Out: {{ \Carbon\Carbon::parse($todayAttendance->clock_out)->format('h:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Monthly Logs</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('employee.attendance.index') }}" method="GET" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Month</label>
                            <select name="month" class="form-control" onchange="this.form.submit()">
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Year</label>
                            <select name="year" class="form-control" onchange="this.form.submit()">
                                @foreach(range(date('Y'), date('Y')-2) as $y)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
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
                            <td colspan="5" class="text-center">No attendance records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
