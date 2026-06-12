<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class FuelLogController extends Controller
{
    public function index()
    {
        $fuelLogs = FuelLog::with('vehicle')
            ->orderBy('fuel_date', 'desc')
            ->get();

        return view('fuel_logs.index', compact('fuelLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();

        return view('fuel_logs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'liters' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'odometer' => 'required|integer|min:0',
            'remarks' => 'nullable',
        ]);

        FuelLog::create($validated);

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', 'Fuel log created successfully.');
    }

    public function edit(FuelLog $fuelLog)
    {
        $vehicles = Vehicle::all();

        return view('fuel_logs.edit', compact(
            'fuelLog',
            'vehicles'
        ));
    }

    public function update(Request $request, FuelLog $fuelLog)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'liters' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'odometer' => 'required|integer|min:0',
            'remarks' => 'nullable',
        ]);

        $fuelLog->update($validated);

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', 'Fuel log updated successfully.');
    }

    public function destroy(FuelLog $fuelLog)
    {
        $fuelLog->delete();

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', 'Fuel log deleted successfully.');
    }
}
