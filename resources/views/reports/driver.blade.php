<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Driver Report
    </h2>

    <div class="mb-4">

    <a href="{{ route('reports.drivers.pdf') }}"
       class="bg-red-600 text-white px-4 py-2 rounded">

        Download PDF

    </a>

</div>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Summary Cards -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-blue-600">
                    Total Drivers
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $totalDrivers }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-green-600">
                    Total Trips
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $totalTrips }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-purple-600">
                    Active Drivers
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $drivers->where('status', 'Active')->count() }}
                </p>
            </div>

        </div>

        <!-- Driver Report Table -->

        <div class="bg-white rounded-lg shadow p-6">

            <h3 class="text-xl font-bold mb-4">
                Driver Performance Report
            </h3>

            <div class="overflow-x-auto">

                <table class="min-w-full border">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="border p-2">Employee No</th>
                            <th class="border p-2">Driver Name</th>
                            <th class="border p-2">License No</th>
                            <th class="border p-2">Phone</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Assigned Trips</th>
                            <th class="border p-2">Working Hours</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($drivers as $driver)

                            @php

                                $totalHours = 0;

                                foreach ($driver->schedules as $schedule) {

                                    $start = strtotime($schedule->departure_time);
                                    $end = strtotime($schedule->arrival_time);

                                    $totalHours += ($end - $start) / 3600;
                                }

                            @endphp

                            <tr>

                                <td class="border p-2">
                                    {{ $driver->employee_no }}
                                </td>

                                <td class="border p-2">
                                    {{ $driver->full_name }}
                                </td>

                                <td class="border p-2">
                                    {{ $driver->license_no }}
                                </td>

                                <td class="border p-2">
                                    {{ $driver->phone }}
                                </td>

                                <td class="border p-2">
                                    {{ $driver->status }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $driver->schedules->count() }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ number_format($totalHours, 1) }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center p-4">

                                    No drivers available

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
