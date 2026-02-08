<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeC<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{
    public function index()
    {
        return redirect()->route('access_logs.monthly');
    }

    // ------------------------------------------------------
    // MONTHLY ATTENDANCE
    // ------------------------------------------------------
    public function monthly(Request $request)
    {
        $month    = $request->month ?? date('Y-m');
        $location = $request->location ?? null;
        $employee = $request->employee_id ?? null;

        $query = AccessLog::select(
                'access_date',
                'employee_id',
                'person_name',
                'device_name',
                DB::raw("MIN(access_time) as first_in"),
                DB::raw("MAX(access_time) as last_out")
            )
            ->where('access_date', 'LIKE', "$month%")
            ->groupBy('access_date', 'employee_id', 'person_name', 'device_name');

        if ($location) {
            $query->where('device_name', $location);
        }

        if ($employee) {
            $query->where('employee_id', $employee);
        }

        $rows = $query->paginate(50);

        // Dropdowns directly from access_logs
        $locations = AccessLog::select('device_name')->distinct()->orderBy('device_name')->pluck('device_name');
        $employees = AccessLog::select('employee_id', 'person_name')->distinct()->orderBy('person_name')->get();

        return view('access_logs.monthly', compact(
            'rows', 'month', 'location', 'locations', 'employees', 'employee'
        ));
    }

    // ------------------------------------------------------
    // DAILY ATTENDANCE
    // ------------------------------------------------------
    public function daily(Request $request)
    {
        $date     = $request->date ?? date('Y-m-d');
        $location = $request->location ?? null;
        $employee = $request->employee_id ?? null;

        $query = AccessLog::select(
                'access_date',
                'employee_id',
                'person_name',
                'device_name',
                DB::raw("MIN(access_time) as first_in"),
                DB::raw("MAX(access_time) as last_out")
            )
            ->where('access_date', $date)
            ->groupBy('access_date', 'employee_id', 'person_name', 'device_name');

        if ($location) {
            $query->where('device_name', $location);
        }

        if ($employee) {
            $query->where('employee_id', $employee);
        }

        $rows = $query->paginate(50);

        // Dropdowns directly from access_logs
        $locations = AccessLog::select('device_name')->distinct()->orderBy('device_name')->pluck('device_name');
        $employees = AccessLog::select('employee_id', 'person_name')->distinct()->orderBy('person_name')->get();

        return view('access_logs.daily', compact(
            'rows', 'date', 'location', 'locations', 'employees', 'employee'
        ));
    }

    // ------------------------------------------------------
    // CSV EXPORT (monthly/daily)
    // ------------------------------------------------------
    public function exportCsv(Request $request)
    {
        $month    = $request->month;
        $date     = $request->date;
        $location = $request->location;
        $employee = $request->employee_id;

        $query = AccessLog::select(
            'access_date',
            'employee_id',
            'person_name',
            'device_name',
            DB::raw("MIN(access_time) as first_in"),
            DB::raw("MAX(access_time) as last_out")
        );

        if ($month) {
            $query->where('access_date', 'LIKE', "$month%");
        }

        if ($date) {
            $query->where('access_date', $date);
        }

        if ($location) {
            $query->where('device_name', $location);
        }

        if ($employee) {
            $query->where('employee_id', $employee);
        }

        $query->groupBy('access_date', 'employee_id', 'person_name', 'device_name');

        $rows = $query->get();

        $filename = $month ? "attendance_$month.csv" : "attendance_$date.csv";
        $headers  = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $columns = ["Date", "Employee ID", "Name", "First IN", "Last OUT", "Device/Location"];

        $callback = function () use ($rows, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($rows as $r) {
                fputcsv($file, [
                    $r->access_date,
                    $r->employee_id,
                    $r->person_name,
                    $r->first_in,
                    $r->last_out,
                    $r->device_name
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ------------------------------------------------------
    // PDF EXPORT (monthly/daily)
    // ------------------------------------------------------
    public function exportPdf(Request $request)
    {
        $month    = $request->month;
        $date     = $request->date;
        $location = $request->location;
        $employee = $request->employee_id;

        $query = AccessLog::select(
            'access_date',
            'employee_id',
            'person_name',
            'device_name',
            DB::raw("MIN(access_time) as first_in"),
            DB::raw("MAX(access_time) as last_out")
        );

        if ($month) {
            $query->where('access_date', 'LIKE', "$month%");
        }

        if ($date) {
            $query->where('access_date', $date);
        }

        if ($location) {
            $query->where('device_name', $location);
        }

        if ($employee) {
            $query->where('employee_id', $employee);
        }

        $query->groupBy('access_date', 'employee_id', 'person_name', 'device_name');

        $rows = $query->get();

        $pdf = Pdf::loadView('access_logs.pdf', compact(
            'rows', 'month', 'date', 'location', 'employee'
        ))->setPaper('A4', 'landscape');

        $filename = $month ? "attendance_$month.pdf" : "attendance_$date.pdf";
        return $pdf->download($filename);
    }
}
