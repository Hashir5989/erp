@extends('layouts.app')

@section('title', 'Manual Attendance')
@section('header', 'Manual Attendance Entry')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Attendance Details</h3>
            </div>
            <form action="{{ route('admin.attendance.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Employee</label>
                        <select class="form-control" name="employee_id" required>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="form-control" name="date" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Clock In</label>
                            <input type="time" class="form-control" name="clock_in">
                        </div>
                        <div class="col-6">
                            <label>Clock Out</label>
                            <input type="time" class="form-control" name="clock_out">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
