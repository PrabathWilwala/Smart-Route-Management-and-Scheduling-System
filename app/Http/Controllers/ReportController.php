<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Schedule;
use App\Models\FuelLog;
use App\Models\MaintenanceLog;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }


public function schedulePdf()
{
$schedules = Schedule::with([
'driver',
'vehicle',
'route'
])
->latest()
->get();

$pdf = Pdf::loadView('reports.pdf.schedule',
    compact('schedules')
);

return $pdf->download('schedule-report.pdf');

}

public function driverPdf()
{
    $drivers = Driver::with('schedules')->get();

    $pdf = Pdf::loadView(
        'reports.pdf.driver',
        compact('drivers')
    );

    return $pdf->download(
        'driver-report.pdf'
    );
}

public function vehiclePdf()
{
$vehicles = Vehicle::with([
'schedules',
'fuelLogs',
'maintenanceLogs'
])->get();

$pdf = Pdf::loadView(
    'reports.pdf.vehicle',
    compact('vehicles')
);

return $pdf->download(
    'vehicle-report.pdf'
);

}

public function fuelPdf()
{
$fuelLogs = FuelLog::with('vehicle')
->latest()
->get();

$pdf = Pdf::loadView(
    'reports.pdf.fuel',
    compact('fuelLogs')
);

return $pdf->download(
    'fuel-report.pdf'
);

}

public function maintenancePdf()
{
$maintenanceLogs = MaintenanceLog::with('vehicle')
->latest()
->get();

$pdf = Pdf::loadView(
    'reports.pdf.maintenance',
    compact('maintenanceLogs')
);

return $pdf->download(
    'maintenance-report.pdf'
);

}

public function monthlySummaryPdf()
{
$totalDrivers = Driver::count();


$totalVehicles = Vehicle::count();

$totalRoutes = Route::count();

$totalSchedules = Schedule::count();


$onTimeTrips =
    Schedule::where('trip_status', 'On Time')->count();

$delayedTrips =
    Schedule::where('trip_status', 'Delayed')->count();

$cancelledTrips =
    Schedule::where('trip_status', 'Cancelled')->count();



$completedTrips =
    Schedule::where(
        'status',
        'Completed'
    )->count();

$totalFuelCost =
    FuelLog::sum('cost');

$totalMaintenanceCost =
    MaintenanceLog::sum('cost');

$pdf = Pdf::loadView(
    'reports.pdf.monthly-summary',
    compact(
        'totalDrivers',
        'totalVehicles',
        'totalRoutes',
        'totalSchedules',
        'completedTrips',
        'totalFuelCost',
        'totalMaintenanceCost',
        'onTimeTrips',
        'delayedTrips',
        'cancelledTrips'
    )
);

return $pdf->download(
    'monthly-summary-report.pdf'
);


}




    public function scheduleReport()
    {
        $schedules = Schedule::with([
            'driver',
            'vehicle',
            'route'
        ])->latest()->get();

        $totalSchedules = $schedules->count();

        $completedSchedules = Schedule::where(
            'status',
            'Completed'
        )->count();

        $onTimeTrips =
    Schedule::where('trip_status', 'On Time')->count();

$delayedTrips =
    Schedule::where('trip_status', 'Delayed')->count();

$cancelledTrips =
    Schedule::where('trip_status', 'Cancelled')->count();


        return view(
            'reports.schedule',
            compact(
                'schedules',
                'totalSchedules',
                'completedSchedules',
                'onTimeTrips',
                'delayedTrips',
                'cancelledTrips'
            )
        );
    }

    public function driverReport()
    {
        $drivers = Driver::with('schedules')->get();

        $totalDrivers = $drivers->count();

        $totalTrips = $drivers->sum(function ($driver) {
            return $driver->schedules->count();
        });

        return view(
            'reports.driver',
            compact(
                'drivers',
                'totalDrivers',
                'totalTrips'
            )
        );
    }

    public function vehicleReport()
    {
        $vehicles = Vehicle::with([
            'schedules',
            'fuelLogs',
            'maintenanceLogs'
        ])->get();

        $totalVehicles = $vehicles->count();

        return view(
            'reports.vehicle',
            compact(
                'vehicles',
                'totalVehicles'
            )
        );
    }

    public function fuelReport()
    {
        $fuelLogs = FuelLog::with('vehicle')
            ->latest()
            ->get();

        $totalFuelCost = FuelLog::sum('cost');

        $totalFuelLiters = FuelLog::sum('liters');

        return view(
            'reports.fuel',
            compact(
                'fuelLogs',
                'totalFuelCost',
                'totalFuelLiters'
            )
        );
    }

    public function maintenanceReport()
    {
        $maintenanceLogs = MaintenanceLog::with('vehicle')
            ->latest()
            ->get();

        $totalMaintenanceCost =
            MaintenanceLog::sum('cost');

        return view(
            'reports.maintenance',
            compact(
                'maintenanceLogs',
                'totalMaintenanceCost'
            )
        );
    }
}
