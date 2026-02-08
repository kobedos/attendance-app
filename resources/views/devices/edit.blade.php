@extends('layouts.app')
@section('title', 'Edit Device')

@section('content')
<div class="max-w-xl mx-auto bg-gray-900 p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-6 text-gray-100">Edit Device</h2>

    <form action="{{ route('devices.update', $device) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-200 mb-1 font-medium">Device Serial</label>
            <input type="text" name="serial" value="{{ $device->serial }}" required
                class="w-full px-4 py-2 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-gray-200 mb-1 font-medium">Device Model</label>
            <input type="text" name="model" value="{{ $device->model }}" required
                class="w-full px-4 py-2 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-gray-200 mb-1 font-medium">Location</label>
            <input type="text" name="location" value="{{ $device->location }}"
                class="w-full px-4 py-2 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-gray-200 mb-1 font-medium">IP Address (optional)</label>
            <input type="text" name="ip_address" value="{{ $device->ip_address }}"
                class="w-full px-4 py-2 rounded-lg bg-gray-800 text-gray-100 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex items-center space-x-3 mt-4">
            <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">Update</button>
            <a href="{{ route('devices.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">Back</a>
        </div>
    </form>
</div>
@endsection