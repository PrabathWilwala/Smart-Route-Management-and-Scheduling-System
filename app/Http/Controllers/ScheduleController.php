<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with([
            'driver',
            'vehicle',
            'route'
        ])->orderBy('id', 'desc')->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $drivers = Driver::where('status', 'Active')->get();
        $vehicles = Vehicle::all();
        $routes = Route::where('status', 'Active')->get();

        return view('schedules.create', compact(
            'drivers',
            'vehicles',
            'routes'
        ));
    }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'driver_id' => 'required|exists:drivers,id',
    //         'vehicle_id' => 'required|exists:vehicles,id',
    //         'route_id' => 'required|exists:routes,id',
    //         'schedule_date' => 'required|date',
    //         'departure_time' => 'required',
    //         'arrival_time' => 'required',
    //         'status' => 'required',
    //     ]);

    //     Schedule::create($validated);

    //     return redirect()
    //         ->route('schedules.index')
    //         ->with('success', 'Schedule created successfully.');
    // }

    public function store(Request $request)
{
    $validated = $request->validate([
    'driver_id' => 'required|exists:drivers,id',
    'vehicle_id' => 'required|exists:vehicles,id',
    'route_id' => 'required|exists:routes,id',
    'schedule_date' => 'required|date',
    'departure_time' => 'required',
    'arrival_time' => 'required|after:departure_time',
    'status' => 'required',
    'trip_status' => 'required',
    ]);


        /*
        |--------------------------------------------------------------------------
        | Driver Conflict Check
        |--------------------------------------------------------------------------
        */

    $driverConflict = Schedule::where('driver_id', $validated['driver_id'])
    ->where('schedule_date', $validated['schedule_date'])
    ->where(function ($query) use ($validated) {

         $query->where(
        'departure_time',
        '<',
        $validated['arrival_time']
        )

        ->where(
            'arrival_time',
            '>',
            $validated['departure_time']
        );

    })
    ->exists();

    if ($driverConflict) {

    return back()
        ->withInput()
        ->withErrors([
            'driver_id' =>
                'Selected driver already has a schedule during this time.'
        ]);
    }

        /*
        |--------------------------------------------------------------------------
        | Vehicle Conflict Check
        |--------------------------------------------------------------------------
        */

    $vehicleConflict = Schedule::where('vehicle_id', $validated['vehicle_id'])
    ->where('schedule_date', $validated['schedule_date'])

    ->where(function ($query) use ($validated) {

         $query->where(
        'departure_time',
        '<',
            $validated['arrival_time']
        )

        ->where(
            'arrival_time',
            '>',
            $validated['departure_time']
        );

    })
    ->exists();

        if ($vehicleConflict) {

            return back()
                ->withInput()
                ->withErrors([
                    'vehicle_id' =>
                        'Selected vehicle is already assigned during this time.'
                ]);
        }

        Schedule::create($validated);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule created successfully.');


}


    public function edit(Schedule $schedule)
    {
        $drivers = Driver::where('status', 'Active')->get();
        $vehicles = Vehicle::all();
        $routes = Route::where('status', 'Active')->get();

        return view('schedules.edit', compact(
            'schedule',
            'drivers',
            'vehicles',
            'routes'
        ));
    }

  public function update(Request $request, Schedule $schedule)
{
    $validated = $request->validate([
    'driver_id' => 'required|exists:drivers,id',
    'vehicle_id' => 'required|exists:vehicles,id',
    'route_id' => 'required|exists:routes,id',
    'schedule_date' => 'required|date',
    'departure_time' => 'required',
    'arrival_time' => 'required|after:departure_time',
    'status' => 'required',
     'trip_status' => 'required',
    ]);


    $driverConflict = Schedule::where('driver_id', $validated['driver_id'])
    ->where('schedule_date', $validated['schedule_date'])
    ->where('id', '!=', $schedule->id)
    ->where(function ($query) use ($validated) {

         $query->where(
        'departure_time',
        '<',
        $validated['arrival_time']
        )

        ->where(
            'arrival_time',
            '>',
            $validated['departure_time']
        );

    })
    ->exists();

    if ($driverConflict) {

    return back()
        ->withInput()
        ->withErrors([
            'driver_id' =>
                'Selected driver already has another schedule during this time.'
        ]);
    }

    $vehicleConflict = Schedule::where('vehicle_id', $validated['vehicle_id'])
    ->where('schedule_date', $validated['schedule_date'])
    ->where('id', '!=', $schedule->id)
    ->where(function ($query) use ($validated) {

         $query->where(
        'departure_time',
        '<',
        $validated['arrival_time']
        )

        ->where(
            'arrival_time',
            '>',
            $validated['departure_time']
        );

    })
    ->exists();

    if ($vehicleConflict)
        {

            return back()
                ->withInput()
                ->withErrors([
                    'vehicle_id' =>
                        'Selected vehicle already has another schedule during this time.'
                ]);
        }

        $schedule->update($validated);

    return redirect()
    ->route('schedules.index')
    ->with('success', 'Schedule updated successfully.');


}


    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
