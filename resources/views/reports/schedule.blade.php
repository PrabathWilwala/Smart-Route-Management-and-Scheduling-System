<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Schedule Report
    </h2>
    <div class="mb-4">

<a href="{{ route('reports.schedules.pdf') }}"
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
                    Total Schedules
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $totalSchedules }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-green-600">
                    Completed Trips
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $completedSchedules }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-purple-600">
                    Completion Rate
                </h3>

                <p class="text-3xl font-bold mt-3">

                    @if($totalSchedules > 0)

                        {{ number_format(($completedSchedules / $totalSchedules) * 100, 1) }}%

                    @else

                        0%

                    @endif

                </p>
            </div>

        </div>

        <!-- Schedule Report Table -->

        <div class="bg-white rounded-lg shadow p-6">

            <h3 class="text-xl font-bold mb-4">
                Schedule Report Details
            </h3>

            <div class="overflow-x-auto">

                <table class="min-w-full border">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="border p-2">Date</th>
                            <th class="border p-2">Route</th>
                            <th class="border p-2">Driver</th>
                            <th class="border p-2">Vehicle</th>
                            <th class="border p-2">Departure</th>
                            <th class="border p-2">Arrival</th>
                            <th class="border p-2">Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($schedules as $schedule)

                            <tr>

                                <td class="border p-2">
                                    {{ $schedule->schedule_date }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->route->route_name ?? 'N/A' }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->driver->full_name ?? 'N/A' }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->vehicle->registration_no ?? 'N/A' }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->departure_time }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->arrival_time }}
                                </td>

                                <td class="border p-2">
                                    {{ $schedule->status }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center p-4">

                                    No schedules available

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
