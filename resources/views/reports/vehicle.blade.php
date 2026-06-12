<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Vehicle Report
    </h2>

    <div class="mb-4">

    <a href="{{ route('reports.vehicles.pdf') }}"
       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

        Download PDF

    </a>

</div>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Summary Cards -->

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-blue-600">
                    Total Vehicles
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $totalVehicles }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-green-600">
                    Available Vehicles
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $vehicles->where('status', 'Available')->count() }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-orange-600">
                    Total Trips
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $vehicles->sum(fn($v) => $v->schedules->count()) }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-purple-600">
                    Maintenance Records
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $vehicles->sum(fn($v) => $v->maintenanceLogs->count()) }}
                </p>
            </div>

        </div>

        <!-- Vehicle Report Table -->

        <div class="bg-white rounded-lg shadow p-6">

            <h3 class="text-xl font-bold mb-4">
                Vehicle Utilization Report
            </h3>

            <div class="overflow-x-auto">

                <table class="min-w-full border">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-2">Registration No</th>
                            <th class="border p-2">Vehicle Type</th>
                            <th class="border p-2">Brand</th>
                            <th class="border p-2">Model</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Trips</th>
                            <th class="border p-2">Fuel Records</th>
                            <th class="border p-2">Maintenance Records</th>
                            <th class="border p-2">Fuel Cost</th>
                            <th class="border p-2">Maintenance Cost</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($vehicles as $vehicle)

                            @php

                                $fuelCost =
                                    $vehicle->fuelLogs->sum('cost');

                                $maintenanceCost =
                                    $vehicle->maintenanceLogs->sum('cost');

                            @endphp

                            <tr>

                                <td class="border p-2">
                                    {{ $vehicle->registration_no }}
                                </td>

                                <td class="border p-2">
                                    {{ $vehicle->vehicle_type }}
                                </td>

                                <td class="border p-2">
                                    {{ $vehicle->brand }}
                                </td>

                                <td class="border p-2">
                                    {{ $vehicle->model }}
                                </td>

                                <td class="border p-2">
                                    {{ $vehicle->status }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $vehicle->schedules->count() }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $vehicle->fuelLogs->count() }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $vehicle->maintenanceLogs->count() }}
                                </td>

                                <td class="border p-2 text-right">
                                    Rs. {{ number_format($fuelCost, 2) }}
                                </td>

                                <td class="border p-2 text-right">
                                    Rs. {{ number_format($maintenanceCost, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10"
                                    class="text-center p-4">

                                    No vehicles available

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>


</x-app-layout>
