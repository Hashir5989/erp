@extends('layouts.app')

@section('title', 'Edit Employee')
@section('header', 'Edit Employee')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Employee: {{ $employee->first_name }} {{ $employee->last_name }}</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form action="{{ route('admin.employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" class="form-control" name="first_name" id="first_name" value="{{ $employee->first_name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" class="form-control" name="last_name" id="last_name" value="{{ $employee->last_name }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="company_email">Company Email</label>
                        <input type="email" class="form-control" name="company_email" id="company_email" value="{{ $employee->company_email }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" class="form-control" name="department" id="department" value="{{ $employee->department }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="designation">Designation</label>
                                <input type="text" class="form-control" name="designation" id="designation" value="{{ $employee->designation }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="joining_date">Joining Date</label>
                        <input type="date" class="form-control" name="joining_date" id="joining_date" value="{{ $employee->joining_date }}">
                    </div>

                    <div class="form-group">
                        <label for="basic_salary">Basic Salary</label>
                        <input type="number" step="0.01" class="form-control" name="basic_salary" id="basic_salary" value="{{ $employee->basic_salary }}">
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
