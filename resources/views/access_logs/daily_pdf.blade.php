<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Attendance — {{ $date }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }

        /* Column widths */
        th.employee_id, td.employee_id { width: 8%; }   /* reduced */
        th.name, td.name { width: 30%; }               /* increased */
        th.device, td.device { width: 25%; }           /* increased */
        th.date, td.date { width: 12%; }
        th.first_in, td.first_in { width: 12%; }
        th.last_out, td.last_out { width: 13%; }
    </style>
</head>
<body>
    <h2>Daily Attendance — {{ $date }}</h2>
    <table>
        <thead>
            <tr>
                <th class="employee_id">Employee ID</th>
                <th class="name">Name</th>
                <th class="device">Device</th>
                <th class="date">Date</th>
                <th class="first_in">First In</th>
                <th class="last_out">Last Out</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td class="employee_id">{{ $row->employee_id }}</td>
                    <td class="name">{{ $row->person_name }}</td>
                    <td class="device">{{ $row->device_name }}</td>
                    <td class="date">{{ $row->access_date }}</td>
                    <td class="first_in">{{ $row->first_in }}</td>
                    <td class="last_out">{{ $row->last_out }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>