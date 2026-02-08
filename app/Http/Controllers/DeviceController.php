<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::latest()->paginate(15);
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'serial'    => 'required|string|max:255|unique:devices,serial',
            'model'     => 'nullable|string|max:255',
            'location'  => 'nullable|string|max:255',
            'ip_address'=> 'nullable|ip',
        ]);

        Device::create([
            'serial'     => $request->serial,
            'model'      => $request->model,
            'location'   => $request->location,
            'ip_address' => $request->ip_address,
            'status'     => 'offline',
        ]);

        return redirect()->route('devices.index')->with('success', 'Device added successfully.');
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'serial'     => 'required|string|max:255|unique:devices,serial,' . $device->id,
            'model'      => 'nullable|string|max:255',
            'location'   => 'nullable|string|max:255',
            'ip_address' => 'nullable|ip',
            'status'     => 'nullable|string|in:offline,online',
        ]);

        $device->update([
            'serial'     => $request->serial,
            'model'      => $request->model ?? $device->model,
            'location'   => $request->location ?? $device->location,
            'ip_address' => $request->ip_address ?? $device->ip_address,
            'status'     => $request->status ?? $device->status,
        ]);

        return redirect()->route('devices.index')->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return back()->with('success', 'Device deleted.');
    }
}