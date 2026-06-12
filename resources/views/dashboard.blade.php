<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Smart Route Management and Scheduling System (SRMSS)
        </h2>
    </x-slot>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Row 1: Main statistics -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <!-- Total Drivers -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Drivers</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Driver::count() }}</p>
                    </div>
                </div>

                <!-- Total Vehicles -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-truck text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Vehicles</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Vehicle::count() }}</p>
                    </div>
                </div>

                <!-- Total Routes -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-road text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Routes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Route::count() }}</p>
                    </div>
                </div>

                <!-- Total Schedules -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-orange-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Schedules</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Schedule::count() }}</p>
                    </div>
                </div>

                <!-- Fuel Logs -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-gas-pump text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Fuel Logs</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\FuelLog::count() }}</p>
                    </div>
                </div>

                <!-- Maintenance Logs -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-wrench text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Maintenance Logs</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\MaintenanceLog::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: Vehicle usage summary -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Total Vehicle Trips -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-route text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Vehicle Trips</p>
                        <p class="text-xl font-bold text-gray-900">{{ $totalTrips }}</p>
                    </div>
                </div>

                <!-- Most Used Vehicle -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-star text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Most Used Vehicle</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $mostUsedVehicle?->registration_no ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $mostUsedVehicle?->schedules_count ?? 0 }} Trips</p>
                    </div>
                </div>

                <!-- Least Used Vehicle -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-arrow-down text-orange-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Least Used Vehicle</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $leastUsedVehicle?->registration_no ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $leastUsedVehicle?->schedules_count ?? 0 }} Trips</p>
                    </div>
                </div>

                <!-- Average Utilization -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Avg Utilization</p>
                        <p class="text-xl font-bold text-gray-900">{{ $averageUtilization }}%</p>
                    </div>
                </div>
            </div>

            <!-- Row 3: Trip performance -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- On Time Trips -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">On Time Trips</p>
                        <p class="text-xl font-bold text-gray-900">{{ $onTimeTrips }}</p>
                    </div>
                </div>

                <!-- Delayed Trips -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Delayed Trips</p>
                        <p class="text-xl font-bold text-gray-900">{{ $delayedTrips }}</p>
                    </div>
                </div>

                <!-- Completed Trips -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-double text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Completed Trips</p>
                        <p class="text-xl font-bold text-gray-900">{{ $completedTripStatus }}</p>
                    </div>
                </div>

                <!-- Cancelled Trips -->
                <div class="bg-white rounded-lg shadow-sm p-4 flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Cancelled Trips</p>
                        <p class="text-xl font-bold text-gray-900">{{ $cancelledTripStatus }}</p>
                    </div>
                </div>
            </div>

            <!-- Depot Operations Summary -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Depot Operations Summary</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Active Routes -->
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-play-circle text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500">Active Routes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Route::where('status','Active')->count() }}</p>
                        </div>
                    </div>

                    <!-- Available Vehicles -->
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-car text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500">Available Vehicles</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Vehicle::where('status','Available')->count() }}</p>
                        </div>
                    </div>

                    <!-- Active Drivers -->
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-check text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500">Active Drivers</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Driver::where('status','Active')->count() }}</p>
                        </div>
                    </div>

                    <!-- Today's Trips -->
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-day text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-500">Today's Trips</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Schedule::whereDate('schedule_date', today())->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Schedules -->
            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Latest Schedules</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-600 uppercase bg-gray-50">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Route</th>
                                <th class="px-4 py-3">Driver</th>
                                <th class="px-4 py-3">Vehicle</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse(
                                \App\Models\Schedule::with([
                                    'route',
                                    'driver',
                                    'vehicle'
                                ])->latest()->take(5)->get()
                                as $schedule
                            )
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $schedule->schedule_date }}</td>
                                    <td class="px-4 py-3">{{ $schedule->route->route_name }}</td>
                                    <td class="px-4 py-3">{{ $schedule->driver->full_name }}</td>
                                    <td class="px-4 py-3">{{ $schedule->vehicle->registration_no }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $status = $schedule->status;
                                            $badgeClass = match($status) {
                                                'Completed' => 'bg-green-100 text-green-800',
                                                'Pending' => 'bg-yellow-100 text-yellow-800',
                                                'In Progress' => 'bg-blue-100 text-blue-800',
                                                'Cancelled' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                        @endphp
                                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">No schedules available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>