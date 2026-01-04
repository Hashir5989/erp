<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function attendanceExport(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $attendances = Attendance::with('user')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $response = new StreamedResponse(function () use ($attendances) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Employee', 'Clock In', 'Clock Out', 'Status', 'Late']);

            foreach ($attendances as $row) {
                fputcsv($handle, [
                    $row->date,
                    $row->user->name ?? 'N/A',
                    $row->clock_in,
                    $row->clock_out,
                    $row->status,
                    $row->is_late ? 'Yes' : 'No'
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=attendance_{$month}_{$year}.csv");

        return $response;
    }

    public function payrollExport(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $payrolls = Payroll::with('user')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $response = new StreamedResponse(function () use ($payrolls) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Employee', 'Month', 'Year', 'Basic Salary', 'Allowance', 'Deduction', 'Net Salary', 'Status']);

            foreach ($payrolls as $row) {
                fputcsv($handle, [
                    $row->user->name ?? 'N/A',
                    $row->month,
                    $row->year,
                    $row->basic_salary,
                    $row->total_allowance,
                    $row->total_deduction,
                    $row->net_salary,
                    $row->status
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=payroll_{$month}_{$year}.csv");

        return $response;
    }
}
