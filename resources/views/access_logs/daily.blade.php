@extends('layouts.app')

@section('title', 'Daily Attendance')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Daily Attendance — {{ $date }}</h1>

        <!-- Export Buttons -->
        <div class="flex gap-2">
            <a href="{{ route('attendance.export.daily.pdf', request()->all()) }}"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
               Export PDF
            </a>
            <a href="{{ route('attendance.export.daily.csv', request()->all()) }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
               Export Excel
            </a>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
        <!-- Date Picker -->
        <input type="date" name="date"
               class="bg-gray-800 text-white p-2 rounded w-44"
               value="{{ $date }}"
               onchange="this.form.submit()">

        <!-- Device Dropdown -->
        <select name="device_name"
                class="bg-gray-800 text-white p-2 rounded w-56"
                onchange="this.form.submit()">
            <option value="">All Devices</option>
            @foreach($devices as $d)
                <option value="{{ $d }}" {{ ($device ?? '') == $d ? 'selected' : '' }}>
                    {{ $d }}
                </option>
            @endforeach
        </select>

        <!-- Employee Dropdown -->
        <select name="employee_id"
                class="bg-gray-800 text-white p-2 rounded w-64"
                onchange="this.form.submit()">
            <option value="">All Employees</option>
            @foreach($employees as $e)
                <option value="{{ $e->employee_id }}" {{ ($employee ?? '') == $e->employee_id ? 'selected' : '' }}>
                    {{ $e->person_name }} ({{ $e->employee_id }})
                </option>
            @endforeach
        </select>
    </form>

    <!-- Attendance Table -->
    <div class="bg-gray-800 p-4 rounded-lg shadow border border-gray-700 overflow-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-700 text-left">
                    <th class="px-3 py-2 w-28">Employee ID</th>
                    <th class="px-3 py-2 w-64">Name</th>
                    <th class="px-3 py-2 w-48">Device</th>
                    <th class="px-3 py-2 w-32">Date</th>
                    <th class="px-3 py-2 w-28">First In</th>
                    <th class="px-3 py-2 w-28">Last Out</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse($rows as $row)
                    <tr class="hover:bg-gray-700/50">
                        <td class="px-3 py-2">{{ $row->employee_id }}</td>
                        <td class="px-3 py-2">{{ $row->person_name }}</td>
                        <td class="px-3 py-2">{{ $row->device_name }}</td>
                        <td class="px-3 py-2">{{ $row->access_date }}</td>
                        <td class="px-3 py-2">{{ $row->first_in }}</td>
                        <td class="px-3 py-2">{{ $row->last_out }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-2 text-center text-gray-400">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $rows->appends(request()->all())->links() }}
    </div>
</div>
@endsection