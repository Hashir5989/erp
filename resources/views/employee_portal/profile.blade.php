@extends('layouts.app')

@section('title', 'My Profile')
@section('header', 'My Profile')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('dist/img/user2-160x160.jpg') }}" 
                         alt="User profile picture">
                </div>
                <h3 class="profile-username text-center">{{ $employee->first_name }} {{ $employee->last_name }}</h3>
                <p class="text-muted text-center">{{ $employee->designation }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Email</b> <a class="float-right">{{ $employee->company_email }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Department</b> <a class="float-right">{{ $employee->department }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Joined</b> <a class="float-right">{{ \Carbon\Carbon::parse($employee->joining_date)->toFormattedDateString() }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-2">
                <h3 class="card-title">Personal Details</h3>
            </div>
            <div class="card-body">
                <strong><i class="fas fa-map-marker-alt mr-1"></i> Address</strong>
                <p class="text-muted">{{ $employee->address ?? 'Not provided' }}</p>
                <hr>

                <strong><i class="fas fa-phone mr-1"></i> Phone</strong>
                <p class="text-muted">{{ $employee->phone ?? 'Not provided' }}</p>
                <hr>

                <strong><i class="fas fa-envelope mr-1"></i> Personal Email</strong>
                <p class="text-muted">{{ $employee->personal_email ?? 'Not provided' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
