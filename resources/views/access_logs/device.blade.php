@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Device Report ({{ $start }} → {{ $end }})</h2>

<table class="min-w-full bg-gray-800 text-white">
    <thead>
        <tr class="bg-gray-700">
            <th class="px-4 py-2">Device / Location</th>
            <th class="px-4 py-2">Logs Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $row)
        <tr class="border-b border-gray-700">
            <td class="px-4 py-2">{{ $row->device_name }}</td>
            <td class="px-4 py-2">{{ $row->logs_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection