@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold">Access Logs</h1>

    <!-- Branch Filter -->
    <form method="GET" class="flex items-center gap-2">
        <select name="branch" class="bg-gray-800 text-white p-2 rounded" onchange="this.form.submit()">
            <option value="">All Branches</option>
            @foreach($branches as $b)
                <option value="{{ $b }}" {{ ($branch ?? '') == $b ? 'selected' : '' }}>
                    {{ $b }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="bg-gray-800 p-4 rounded-lg shadow border border-gray-700 overflow-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-700 text-left">
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Employee ID</th>
                    <th class="px-3 py-2">Name</th>
                    <th class="px-3 py-2">Device Name</th>
                    <th class="px-3 py-2">Serial</th>
                    <th class="px-3 py-2">Branch</th>
                    <th class="px-3 py-2">Access Date</th>
                    <th class="px-3 py-2">Access Time</th>
                    <th class="px-3 py-2">Result</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach($logs as $log)
                <tr class="hover:bg-gray-700/50">
                    <td class="px-3 py-2">{{ $log->id }}</td>
                    <td class="px-3 py-2">{{ $log->employee_id }}</td>
                    <td class="px-3 py-2">{{ $log->person_name }}</td>
                    <td class="px-3 py-2">{{ $log->device_name }}</td>
                    <td class="px-3 py-2">{{ $log->device_serial }}</td>
                    <td class="px-3 py-2">{{ $log->device->location ?? 'N/A' }}</td>
                    <td class="px-3 py-2">{{ $log->access_date }}</td>
                    <td class="px-3 py-2">{{ $log->access_time }}</td>
                    <td class="px-3 py-2">
                        @if($log->authentication_result == '1')
                            <span class="text-green-400 font-semibold">Success</span>
                        @else
                            <span class="text-red-400 font-semibold">Failed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->appends(['branch' => $branch])->links() }}
    </div>
</div>
@endsection