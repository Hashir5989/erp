@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="row">
    @hasrole('admin|hr')
    <div class="col-lg-4 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $data['total_employees'] }}</h3>
                <p>Total Employees</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('admin.employees.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-4 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $data['present_today'] }}</h3>
                <p>Present Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="{{ route('admin.attendance.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-4 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $data['pending_leaves'] }}</h3>
                <p>Pending Leave Requests</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <a href="{{ route('admin.leaves.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    @endhasrole

    @unlessrole('admin|hr')
    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $data['my_attendance'] ? 'Present' : 'Not Marked' }}</h3>
                <p>Today's Status</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-6">
        <div class="small-box bg-purple">
            <div class="inner">
                <h3>
                    @if($data['recent_leave'])
                        {{ ucfirst($data['recent_leave']->status) }}
                    @else
                        No Request
                    @endif
                </h3>
                <p>Reference: {{ $data['recent_leave']->leave_type ?? 'N/A' }}</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $data['latest_pay'] ? '$'.number_format($data['latest_pay']->net_salary) : 'N/A' }}</h3>
                <p>Last Payroll</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-check-alt"></i>
            </div>
        </div>
    </div>
    @endunlessrole
</div>
@endsection
