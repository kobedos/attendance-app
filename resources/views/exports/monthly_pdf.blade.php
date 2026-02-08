<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Attendance for {{ $month }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background: #f0f0f0; }
        td.id { width: 10%; } 
        td.name { width: 30%; } 
    </style>
</head>
<body>
    <h2>Monthly Attendance — {{ $month }}</h2>
    @if($branch)
        <p>Branch: {{ $branch }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Date</th>
                <th>First IN</th>
                <th>Last OUT</th>
                <th>Branch</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="id">{{ $row->employee_id }}</td>
                    <td class="name">{{ $row->person_name }}</td>
                    <td>{{ $row->access_date }}</td>
                    <td>{{ $row->first_in }}</td>
                    <td>{{ $row->last_out }}</td>
                    <td>{{ $row->device->location ?? 'N/A' }}</td>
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