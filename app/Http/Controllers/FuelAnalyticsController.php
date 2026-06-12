<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class FuelAnalyticsController extends Controller
{
    public function index()
    {
        $totalFuelLiters = FuelLog::sum('liters');

        $totalFuelCost = FuelLog::sum('cost');

        $highestFuelVehicle = Vehicle::withSum(
            'fuelLogs',
            'liters'
        )
        ->orderByDesc('fuel_logs_sum_liters')
        ->first();

        $fuelByVehicle = Vehicle::withSum(
            'fuelLogs',
            'liters'
        )
        ->withSum(
            'fuelLogs',
            'cost'
        )
        ->get();

        $monthlyFuelCost = FuelLog::selectRaw(
            "strftime('%Y-%m', fuel_date) as month,
             SUM(cost) as total_cost"
        )
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return view(
            'fuel_analytics.index',
            compact(
                'totalFuelLiters',
                'totalFuelCost',
                'highestFuelVehicle',
                'fuelByVehicle',
                'monthlyFuelCost'
            )
        );
    }
}