<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Attendance - {{ $month }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }

        /* Column widths */
        th.date, td.date { width: 12%; }       /* increased from 10% */
        th.employee_id, td.employee_id { width: 8%; }
        th.name, td.name { width: 33%; }       /* slightly reduced to balance */
        th.first_in, td.first_in { width: 12%; }
        th.last_out, td.last_out { width: 12%; }
        th.device, td.device { width: 23%; }
    </style>
</head>
<body>
    <h2>Monthly Attendance — {{ $month }}</h2>

    <table>
        <thead>
            <tr>
                <th class="date">Date</th>
                <th class="employee_id">Employee ID</th>
                <th class="name">Name</th>
                <th class="first_in">First IN</th>
                <th class="last_out">Last OUT</th>
                <th class="device">Device</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    <td class="date">{{ $r->access_date }}</td>
                    <td class="employee_id">{{ $r->employee_id }}</td>
                    <td class="name">{{ $r->person_name }}</td>
                    <td class="first_in">{{ $r->first_in }}</td>
                    <td class="last_out">{{ $r->last_out }}</td>
                    <td class="device">{{ $r->device_name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>