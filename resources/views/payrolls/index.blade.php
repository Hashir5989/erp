@extends('layouts.app')

@section('title', 'Payroll Management')
@section('header', 'Payroll Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Generated Payrolls</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.reports.payroll.export', request()->all()) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                    <a href="{{ route('admin.payrolls.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Generate Payroll
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee</th>
                            <th>Month/Year</th>
                            <th>Basic</th>
                            <th>Net Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrolls as $payroll)
                        <tr>
                            <td>{{ $payroll->id }}</td>
                            <td>{{ $payroll->user->name }}</td>
                            <td>{{ $payroll->month }} / {{ $payroll->year }}</td>
                            <td>{{ number_format($payroll->basic_salary, 2) }}</td>
                            <td>{{ number_format($payroll->net_salary, 2) }}</td>
                            <td>
                                @if($payroll->status == 'paid')
                                    <span class="badge badge-success">Paid</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($payroll->status == 'pending')
                                <form action="{{ route('admin.payrolls.markPaid', $payroll->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-xs btn-success"><i class="fas fa-check-circle"></i> Mark Paid</button>
                                </form>
                                @endif
                                <a href="#" class="btn btn-xs btn-info"><i class="fas fa-file-pdf"></i> PDF</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No payroll records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
