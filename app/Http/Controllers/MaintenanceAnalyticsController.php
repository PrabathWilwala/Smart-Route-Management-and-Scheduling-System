<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Models\Vehicle;

class MaintenanceAnalyticsController extends Controller
{
    public function index()
    {
        $totalMaintenanceCost =
            MaintenanceLog::sum('cost');

        $totalMaintenanceRecords =
            MaintenanceLog::count();

        $mostExpensiveVehicle = Vehicle::withSum(
            'maintenanceLogs',
            'cost'
        )
        ->orderByDesc('maintenance_logs_sum_cost')
        ->first();

        $maintenanceByVehicle = Vehicle::withSum(
            'maintenanceLogs',
            'cost'
        )
        ->withCount(
            'maintenanceLogs'
        )
        ->get();

        $upcomingServices =
            MaintenanceLog::with('vehicle')
            ->whereNotNull('next_service_date')
            ->whereDate(
                'next_service_date',
                '>=',
                today()
            )
            ->orderBy('next_service_date')
            ->take(10)
            ->get();

        return view(
            'maintenance_analytics.index',
            compact(
                'totalMaintenanceCost',
                'totalMaintenanceRecords',
                'mostExpensiveVehicle',
                'maintenanceByVehicle',
                'upcomingServices'
            )
        );
    }
}