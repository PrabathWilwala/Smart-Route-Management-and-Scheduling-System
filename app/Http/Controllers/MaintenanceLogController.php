<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceLogController extends Controller
{
    public function index()
    {
        $maintenanceLogs = MaintenanceLog::with('vehicle')
            ->orderBy('maintenance_date', 'desc')
            ->get();

        return view('maintenance_logs.index', compact('maintenanceLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();

        return view('maintenance_logs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|max:255',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'nullable',
            'next_service_date' => 'nullable|date',
        ]);

        MaintenanceLog::create($validated);

        return redirect()
            ->route('maintenance-logs.index')
            ->with('success', 'Maintenance log created successfully.');
    }

    public function edit(MaintenanceLog $maintenanceLog)
    {
        $vehicles = Vehicle::all();

        return view('maintenance_logs.edit', compact(
            'maintenanceLog',
            'vehicles'
        ));
    }

    public function update(Request $request, MaintenanceLog $maintenanceLog)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|max:255',
            'maintenance_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'nullable',
            'next_service_date' => 'nullable|date',
        ]);

        $maintenanceLog->update($validated);

        return redirect()
            ->route('maintenance-logs.index')
            ->with('success', 'Maintenance log updated successfully.');
    }

    public function destroy(MaintenanceLog $maintenanceLog)
    {
        $maintenanceLog->delete();

        return redirect()
            ->route('maintenance-logs.index')
            ->with('success', 'Maintenance log deleted successfully.');
    }
}