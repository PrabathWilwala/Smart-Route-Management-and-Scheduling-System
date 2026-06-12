<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
{
    $vehicles = Vehicle::with('schedules')
        ->orderBy('id', 'desc')
        ->get();

    $totalTrips = \App\Models\Schedule::count();

    return view('vehicles.index', compact(
        'vehicles',
        'totalTrips'
    ));
}

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_no' => 'required|unique:vehicles',
            'vehicle_type' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'capacity' => 'nullable',
            'fuel_type' => 'required',
            'status' => 'required',
        ]);

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle created successfully.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'registration_no' => 'required|unique:vehicles,registration_no,' . $vehicle->id,
            'vehicle_type' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'capacity' => 'nullable',
            'fuel_type' => 'required',
            'status' => 'required',
        ]);

        $vehicle->update($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }
}
