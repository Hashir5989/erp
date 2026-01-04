@extends('layouts.app')

@section('title', 'System Settings')
@section('header', 'System Settings')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Configurations</h3>
            </div>
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <ul class="nav nav-pills flex-column" id="settingsTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab">General</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="attendance-tab" data-toggle="tab" href="#attendance" role="tab">Attendance</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="payroll-tab" data-toggle="tab" href="#payroll" role="tab">Payroll</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-9 border-left">
                            <div class="tab-content" id="settingsTabContent">
                                <!-- General Settings -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel">
                                    <h5>General Settings</h5>
                                    <div class="form-group">
                                        <label>Company Name</label>
                                        <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name'] ?? 'HRMS Enterprise' }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Contact Email</label>
                                        <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? 'admin@erp.com' }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Currency Symbol</label>
                                        <input type="text" name="currency_symbol" class="form-control" value="{{ $settings['currency_symbol'] ?? '$' }}">
                                    </div>
                                </div>
                                
                                <!-- Attendance Settings -->
                                <div class="tab-pane fade" id="attendance" role="tabpanel">
                                    <h5>Attendance Settings</h5>
                                    <div class="form-group">
                                        <label>Standard Office In Time</label>
                                        <input type="time" name="office_in_time" class="form-control" value="{{ $settings['office_in_time'] ?? '09:00' }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Grace Period (Minutes)</label>
                                        <input type="number" name="grace_period" class="form-control" value="{{ $settings['grace_period'] ?? '15' }}">
                                    </div>
                                </div>

                                <!-- Payroll Settings -->
                                <div class="tab-pane fade" id="payroll" role="tabpanel">
                                    <h5>Payroll & Leaves</h5>
                                    <div class="form-group">
                                        <label>Yearly Leave Quota</label>
                                        <input type="number" name="yearly_leave_quota" class="form-control" value="{{ $settings['yearly_leave_quota'] ?? '20' }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Tax Percentage (%)</label>
                                        <input type="number" step="0.01" name="tax_percentage" class="form-control" value="{{ $settings['tax_percentage'] ?? '10.00' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary float-right">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
