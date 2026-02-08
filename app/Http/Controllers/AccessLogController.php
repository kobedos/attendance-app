<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class AccessLogController extends Controller
{
    // ------------------------------------------------------
    // LIST ALL ACCESS LOGS
    // ------------------------------------------------------
    public function index(Request $request)
    {
        $branch = $request->branch ?? null;

        $query = AccessLog::with('device');

        if ($branch) {
            $query->whereHas('device', fn($q) => $q->where('location', $branch));
        }

        $logs = $query->orderBy('access_date', 'desc')
                      ->orderBy('access_time', 'desc')
                      ->paginate(50);

        $branches = \App\Models\Device::pluck('location')->unique();

        return view('access_logs.index', compact('logs', 'branches', 'branch'));
    }

    // ------------------------------------------------------
    // DAILY ATTENDANCE
    // ------------------------------------------------------
    public function daily(Request $request)
{
    $date = $request->date ?? date('Y-m-d');
    $device = $request->device_name ?? null;
    $employee = $request->employee_id ?? null;

    $query = AccessLog::select(
        'employee_id',
        'person_name',
        'device_name',
        'access_date',
        DB::raw('MIN(access_time) as first_in'),
        DB::raw('MAX(access_time) as last_out')
    )
    ->where('access_date', $date)
    ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
    ->orderBy('first_in'); // order by aggregated column

    if ($device) $query->where('device_name', $device);
    if ($employee) $query->where('employee_id', $employee);

    $rows = $query->paginate(50);

    $devices = AccessLog::select('device_name')->distinct()->pluck('device_name');
    $employees = AccessLog::select('employee_id', 'person_name')->distinct()->get();

    return view('access_logs.daily', compact('rows', 'date', 'device', 'devices', 'employee', 'employees'));
}

    // ------------------------------------------------------
    // MONTHLY ATTENDANCE
    // ------------------------------------------------------
    public function monthly(Request $request)
    {
        $month = $request->month ?? date('Y-m');
        $device = $request->device_name ?? null;
        $employee = $request->employee_id ?? null;

        $query = AccessLog::select(
            'employee_id',
            'person_name',
            'device_name',
            'access_date',
            DB::raw('MIN(access_time) as first_in'),
            DB::raw('MAX(access_time) as last_out')
        )
        ->where('access_date', 'LIKE', "$month-%")
        ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
        ->orderBy('access_date');

        if ($device) $query->where('device_name', $device);
        if ($employee) $query->where('employee_id', $employee);

        $rows = $query->paginate(50);

        $devices = AccessLog::select('device_name')->distinct()->pluck('device_name');
        $employees = AccessLog::select('employee_id', 'person_name')->distinct()->get();

        return view('access_logs.monthly', compact('rows', 'month', 'device', 'devices', 'employee', 'employees'));
    }

    // ------------------------------------------------------
    // TODAY'S ATTENDANCE
    // ------------------------------------------------------
    public function todaysAttendance(Request $request)
    {
        $today = date('Y-m-d');
        $device = $request->device_name ?? null;
        $employee = $request->employee_id ?? null;

        $query = AccessLog::select(
            'employee_id',
            'person_name',
            'device_name',
            'access_date',
            DB::raw('MIN(access_time) as first_in'),
            DB::raw('MAX(access_time) as last_out')
        )
        ->where('access_date', $today)
        ->groupBy('employee_id', 'person_name', 'device_name', 'access_date');

        if ($device) $query->where('device_name', $device);
        if ($employee) $query->where('employee_id', $employee);

        $rows = $query->paginate(50);

        $devices = AccessLog::select('device_name')->distinct()->pluck('device_name');
        $employees = AccessLog::select('employee_id', 'person_name')->distinct()->get();

        return view('access_logs.today', compact('rows', 'today', 'device', 'devices', 'employee', 'employees'));
    }

    // ------------------------------------------------------
    // DEVICE REPORT
    // ------------------------------------------------------
    public function deviceReport(Request $request)
    {
        $start = $request->start_date ?? date('Y-m-01');
        $end   = $request->end_date ?? date('Y-m-d');

        $rows = AccessLog::select(
            'device_name',
            DB::raw('COUNT(*) as logs_count')
        )
        ->whereBetween('access_date', [$start, $end])
        ->groupBy('device_name')
        ->get();

        return view('access_logs.device', compact('rows', 'start', 'end'));
    }

    // ------------------------------------------------------
    // EXPORT DAILY ATTENDANCE
    // ------------------------------------------------------
    public function exportDailyPdf(Request $request)
    {
        $date = $request->date ?? date('Y-m-d');
        $rows = $this->getAttendanceRows($date);
        $pdf = Pdf::loadView('access_logs.daily_pdf', compact('rows','date'));
        return $pdf->download("daily_attendance_{$date}.pdf");
    }

    public function exportDailyCsv(Request $request)
    {
        $date = $request->date ?? date('Y-m-d');
        $rows = $this->getAttendanceRows($date);

        $csvData = "Employee ID,Name,Device,Date,First In,Last Out\n";
        foreach ($rows as $row) {
            $csvData .= "{$row->employee_id},\"{$row->person_name}\",{$row->device_name},{$row->access_date},{$row->first_in},{$row->last_out}\n";
        }

        return Response::make($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"daily_attendance_{$date}.csv\""
        ]);
    }

    // ------------------------------------------------------
// EXPORT MONTHLY ATTENDANCE
// ------------------------------------------------------
public function monthlyPdf(Request $request)
{
    $month = $request->month ?? date('Y-m');
    $device = $request->device_name ?? null;
    $employee = $request->employee_id ?? null;

    $query = AccessLog::select(
        'employee_id',
        'person_name',
        'device_name',
        'access_date',
        DB::raw('MIN(access_time) as first_in'),
        DB::raw('MAX(access_time) as last_out')
    )
    ->where('access_date', 'LIKE', "$month-%")
    ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
    ->orderBy('access_date');

    if ($device) $query->where('device_name', $device);
    if ($employee) $query->where('employee_id', $employee);

    $rows = $query->get();

    $pdf = Pdf::loadView('access_logs.monthly_pdf', compact('rows', 'month'))
        ->setPaper('a4', 'landscape'); // optional landscape for wider table

    return $pdf->download("monthly_attendance_{$month}.pdf");
}

public function exportMonthlyCsv(Request $request)
{
    $month = $request->month ?? date('Y-m');
    $device = $request->device_name ?? null;
    $employee = $request->employee_id ?? null;

    $query = AccessLog::select(
        'employee_id',
        'person_name',
        'device_name',
        'access_date',
        DB::raw('MIN(access_time) as first_in'),
        DB::raw('MAX(access_time) as last_out')
    )
    ->where('access_date', 'LIKE', "$month-%")
    ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
    ->orderBy('access_date');

    if ($device) $query->where('device_name', $device);
    if ($employee) $query->where('employee_id', $employee);

    $rows = $query->get();

    $csvData = "Date,Employee ID,Name,First In,Last Out,Device\n";
    foreach ($rows as $row) {
        $csvData .= "{$row->access_date},{$row->employee_id},\"{$row->person_name}\",{$row->first_in},{$row->last_out},{$row->device_name}\n";
    }

    return Response::make($csvData, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"monthly_attendance_{$month}.csv\""
    ]);
}

    // ------------------------------------------------------
    // HELPER METHODS
    // ------------------------------------------------------
    private function getAttendanceRows($date)
    {
        return AccessLog::select(
            'employee_id',
            'person_name',
            'device_name',
            'access_date',
            DB::raw('MIN(access_time) as first_in'),
            DB::raw('MAX(access_time) as last_out')
        )
        ->where('access_date', $date)
        ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
        ->get();
    }

    private function getMonthlyAttendanceRows($month)
    {
        return AccessLog::select(
            'employee_id',
            'person_name',
            'device_name',
            'access_date',
            DB::raw('MIN(access_time) as first_in'),
            DB::raw('MAX(access_time) as last_out')
        )
        ->where('access_date', 'LIKE', "$month-%")
        ->groupBy('employee_id', 'person_name', 'device_name', 'access_date')
        ->orderBy('access_date')
        ->get();
    }
}