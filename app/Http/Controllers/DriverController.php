<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
{
    $drivers = Driver::with('schedules')
        ->orderBy('id', 'desc')
        ->get();

    return view('drivers.index', compact('drivers'));
}

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_no' => 'required|unique:drivers,employee_no',
            'full_name' => 'required|max:255',
            'nic' => 'required|unique:drivers,nic',
            'license_no' => 'required|unique:drivers,license_no',
            'license_expiry' => 'required|date',
            'phone' => 'nullable|max:20',
            'address' => 'nullable',
            'status' => 'required',
        ]);

        Driver::create($validated);

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Driver created successfully.');
    }

    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'employee_no' => 'required|unique:drivers,employee_no,' . $driver->id,
            'full_name' => 'required|max:255',
            'nic' => 'required|unique:drivers,nic,' . $driver->id,
            'license_no' => 'required|unique:drivers,license_no,' . $driver->id,
            'license_expiry' => 'required|date',
            'phone' => 'nullable|max:20',
            'address' => 'nullable',
            'status' => 'required',
        ]);

        $driver->update($validated);

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Driver deleted successfully.');
    }
}
