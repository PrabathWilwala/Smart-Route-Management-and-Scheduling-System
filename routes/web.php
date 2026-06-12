<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\FuelLogController;
use App\Http\Controllers\MaintenanceLogController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuelAnalyticsController;
use App\Http\Controllers\MaintenanceAnalyticsController;
use App\Http\Controllers\ReportController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin + Supervisor
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Admin|Supervisor'])->group(function () {

/*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */


 Route::get('/reports',
        [ReportController::class,'index'])
        ->name('reports.index');

    Route::get('/reports/schedules',
        [ReportController::class,'scheduleReport'])
        ->name('reports.schedules');

    Route::get('/reports/drivers',
        [ReportController::class,'driverReport'])
        ->name('reports.drivers');

    Route::get('/reports/vehicles',
        [ReportController::class,'vehicleReport'])
        ->name('reports.vehicles');

    Route::get('/reports/fuel',
        [ReportController::class,'fuelReport'])
        ->name('reports.fuel');

    Route::get('/reports/maintenance',
        [ReportController::class,'maintenanceReport'])
        ->name('reports.maintenance');



        
        Route::get('/reports/schedules/pdf',
[ReportController::class, 'schedulePdf']
)->name('reports.schedules.pdf');

Route::get(
    '/reports/drivers/pdf',
    [ReportController::class, 'driverPdf']
)->name('reports.drivers.pdf');

Route::get(
'/reports/vehicles/pdf',
[ReportController::class, 'vehiclePdf']
)->name('reports.vehicles.pdf');

Route::get(
'/reports/fuel/pdf',
[ReportController::class, 'fuelPdf']
)->name('reports.fuel.pdf');

Route::get(
'/reports/maintenance/pdf',
[ReportController::class, 'maintenancePdf']
)->name('reports.maintenance.pdf');

Route::get(
'/reports/monthly-summary/pdf',
[ReportController::class, 'monthlySummaryPdf']
)->name('reports.monthly-summary.pdf');



    /*
    |--------------------------------------------------------------------------
    | Driver Management
    |--------------------------------------------------------------------------
    */

    Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
    Route::get('/drivers/create', [DriverController::class, 'create'])->name('drivers.create');
    Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
    Route::get('/drivers/{driver}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
    Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
    Route::delete('/drivers/{driver}', [DriverController::class, 'destroy'])->name('drivers.destroy');

    /*
    |--------------------------------------------------------------------------
    | Vehicle Management
    |--------------------------------------------------------------------------
    */

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    /*
    |--------------------------------------------------------------------------
    | Route Management
    |--------------------------------------------------------------------------
    */

    Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
    Route::get('/routes/create', [RouteController::class, 'create'])->name('routes.create');
    Route::post('/routes', [RouteController::class, 'store'])->name('routes.store');
    Route::get('/routes/{route}/edit', [RouteController::class, 'edit'])->name('routes.edit');
    Route::put('/routes/{route}', [RouteController::class, 'update'])->name('routes.update');
    Route::delete('/routes/{route}', [RouteController::class, 'destroy'])->name('routes.destroy');

    /*
    |--------------------------------------------------------------------------
    | Schedule Management
    |--------------------------------------------------------------------------
    */

    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

});

/*
|--------------------------------------------------------------------------
| Admin + Staff
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Admin|Staff'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Fuel Log Management
    |--------------------------------------------------------------------------
    */

    Route::get('/fuel-logs', [FuelLogController::class, 'index'])->name('fuel-logs.index');
    Route::get('/fuel-logs/create', [FuelLogController::class, 'create'])->name('fuel-logs.create');
    Route::post('/fuel-logs', [FuelLogController::class, 'store'])->name('fuel-logs.store');
    Route::get('/fuel-logs/{fuelLog}/edit', [FuelLogController::class, 'edit'])->name('fuel-logs.edit');
    Route::put('/fuel-logs/{fuelLog}', [FuelLogController::class, 'update'])->name('fuel-logs.update');
    Route::delete('/fuel-logs/{fuelLog}', [FuelLogController::class, 'destroy'])->name('fuel-logs.destroy');


    Route::get(
    '/fuel-analytics',
    [FuelAnalyticsController::class, 'index']
)->name('fuel.analytics');

Route::get(
    '/maintenance-analytics',
    [MaintenanceAnalyticsController::class, 'index']
)->name('maintenance.analytics');

    /*
    |--------------------------------------------------------------------------
    | Maintenance Log Management
    |--------------------------------------------------------------------------
    */

    Route::get('/maintenance-logs', [MaintenanceLogController::class, 'index'])->name('maintenance-logs.index');
    Route::get('/maintenance-logs/create', [MaintenanceLogController::class, 'create'])->name('maintenance-logs.create');
    Route::post('/maintenance-logs', [MaintenanceLogController::class, 'store'])->name('maintenance-logs.store');
    Route::get('/maintenance-logs/{maintenanceLog}/edit', [MaintenanceLogController::class, 'edit'])->name('maintenance-logs.edit');
    Route::put('/maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'update'])->name('maintenance-logs.update');
    Route::delete('/maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'destroy'])->name('maintenance-logs.destroy');

});


 /*                                                                         |
| -------------------------------------------------------------------------- |
| User Management (Admin Only)                                               |
| -------------------------------------------------------------------------- |
| */                                                                         

Route::middleware(['auth', 'role:Admin'])->group(function () {


Route::get('/users', [UserManagementController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserManagementController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserManagementController::class, 'store'])
    ->name('users.store');

Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserManagementController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
    ->name('users.destroy');


});






/*
|--------------------------------------------------------------------------
| Profile (All Authenticated Users)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
