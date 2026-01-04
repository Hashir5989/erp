@extends('layouts.app')

@section('title', 'View Employee')
@section('header', 'Employee Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Profile Image -->
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('dist/img/user2-160x160.jpg') }}" 
                         alt="User profile picture">
                </div>

                <h3 class="profile-username text-center">{{ $employee->first_name }} {{ $employee->last_name }}</h3>

                <p class="text-muted text-center">{{ $employee->designation ?? 'Employee' }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Department</b> <a class="float-right">{{ $employee->department ?? 'N/A' }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Joined</b> <a class="float-right">{{ \Carbon\Carbon::parse($employee->joining_date)->toDateString() }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Email</b> <a class="float-right">{{ $employee->company_email }}</a>
                    </li>
                </ul>

                <a href="{{ route('admin.employees.edit', $employee->id) }}" class="btn btn-primary btn-block"><b>Edit Profile</b></a>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Details</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="active tab-pane" id="activity">
                        <!-- Detail content placeholder -->
                        <div class="post">
                             <p>Additional details regarding address, phone, and emergency contacts can be displayed here.</p>
                             <dl class="row">
                                <dt class="col-sm-4">Phone</dt>
                                <dd class="col-sm-8">{{ $employee->phone ?? 'N/A' }}</dd>
                                
                                <dt class="col-sm-4">Address</dt>
                                <dd class="col-sm-8">{{ $employee->address ?? 'N/A' }}</dd>

                                <dt class="col-sm-4">Basic Salary</dt>
                                <dd class="col-sm-8">${{ number_format($employee->basic_salary, 2) }}</dd>
                             </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
