<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance for {{ $date }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background: #f0f0f0; }

        /* Set column widths */
        th.employee-id, td.employee-id { width: 10%; }
        th.person-name, td.person-name { width: 40%; }
        th.first-in, td.first-in,
        th.last-out, td.last-out,
        th.branch, td.branch { width: 16.66%; } /* equally divide remaining columns */
    </style>
</head>
<body>
    <h2>Attendance — {{ $date }}</h2>
    @if($branch)
        <p>Branch: {{ $branch }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th class="employee-id">Employee ID</th>
                <th class="person-name">Name</th>
                <th class="first-in">First IN</th>
                <th class="last-out">Last OUT</th>
                <th class="branch">Branch</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="employee-id">{{ $row->employee_id }}</td>
                    <td class="person-name">{{ $row->person_name }}</td>
                    <td class="first-in">{{ $row->first_in }}</td>
                    <td class="last-out">{{ $row->last_out }}</td>
                    <td class="branch">{{ $row->device->location ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>