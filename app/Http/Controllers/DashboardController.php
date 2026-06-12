<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\FuelLog;
use App\Models\MaintenanceLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTrips = Schedule::count();

        $vehicles = Vehicle::withCount('schedules')->get();

        $mostUsedVehicle = $vehicles->sortByDesc('schedules_count')->first();

        $leastUsedVehicle = $vehicles->sortBy('schedules_count')->first();

        $averageUtilization = 0;

        if ($vehicles->count() > 0 && $totalTrips > 0) {

            $averageUtilization = $vehicles->avg(function ($vehicle) use ($totalTrips) {

                return ($vehicle->schedules_count / $totalTrips) * 100;
            });
        }

        return view('dashboard', [

            /*
            |--------------------------------------------------------------------------
            | Dashboard Cards
            |--------------------------------------------------------------------------
            */

            'totalDrivers' => Driver::count(),

            'totalVehicles' => Vehicle::count(),

            'totalRoutes' => Route::count(),

            'totalSchedules' => Schedule::count(),




            'onTimeTrips' =>
    Schedule::where('trip_status', 'On Time')->count(),

'delayedTrips' =>
    Schedule::where('trip_status', 'Delayed')->count(),

'completedTripStatus' =>
    Schedule::where('trip_status', 'Completed')->count(),

'cancelledTripStatus' =>
    Schedule::where('trip_status', 'Cancelled')->count(),



            'completedTrips' =>
                Schedule::where('status', 'Completed')->count(),

            'availableVehicles' =>
                Vehicle::where('status', 'Available')->count(),

            'activeDrivers' =>
                Driver::where('status', 'Active')->count(),

            'fuelLogsCount' =>
                FuelLog::count(),

            'maintenanceLogsCount' =>
                MaintenanceLog::count(),

            /*
            |--------------------------------------------------------------------------
            | Vehicle Analytics
            |--------------------------------------------------------------------------
            */

            'totalTrips' => $totalTrips,

            'mostUsedVehicle' => $mostUsedVehicle,

            'leastUsedVehicle' => $leastUsedVehicle,

            'averageUtilization' =>
                round($averageUtilization, 1),

            /*
            |--------------------------------------------------------------------------
            | Recent Records
            |--------------------------------------------------------------------------
            */

            'recentSchedules' =>
                Schedule::with([
                    'route',
                    'driver',
                    'vehicle'
                ])
                ->latest()
                ->take(5)
                ->get(),

            'recentFuelLogs' =>
                FuelLog::latest()
                ->take(5)
                ->get(),

            'recentMaintenanceLogs' =>
                MaintenanceLog::latest()
                ->take(5)
                ->get(),
        ]);
    }
}