@extends('layouts.app')
@section('title', 'Devices')

@section('content')
<div class="overflow-x-auto">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Devices</h2>
        <a href="{{ route('devices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ Add Device</a>
    </div>

    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">#</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Serial</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Model</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Location</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">IP Address</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Status</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Added On</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-200">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($devices as $device)
                <tr class="bg-gray-900 hover:bg-gray-800">
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">{{ $device->serial }}</td>
                    <td class="px-4 py-2">{{ $device->model ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $device->location ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $device->ip_address ?? '-' }}</td>
                    <td class="px-4 py-2">{{ ucfirst($device->status) }}</td>
                    <td class="px-4 py-2">{{ $device->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('devices.edit', $device) }}" class="px-2 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('devices.destroy', $device) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this device?')" class="px-2 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-2 text-center text-gray-400">No devices found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $devices->links() }}
    </div>
</div>
@endsection