<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Maintenance Analytics
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-blue-600">
            Total Maintenance Cost
        </h3>

        <p class="text-3xl mt-3">
            Rs. {{ number_format($totalMaintenanceCost,2) }}
        </p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-green-600">
            Maintenance Records
        </h3>

        <p class="text-3xl mt-3">
            {{ $totalMaintenanceRecords }}
        </p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-red-600">
            Most Expensive Vehicle
        </h3>

        <p class="font-bold mt-3">
            {{ $mostExpensiveVehicle?->registration_no }}
        </p>

        <p>
            Rs.
            {{ number_format(
                $mostExpensiveVehicle?->maintenance_logs_sum_cost ?? 0,
                2
            ) }}
        </p>
    </div>

</div>

<div class="bg-white shadow rounded p-6 mb-8">

    <h3 class="font-bold mb-4">
        Maintenance Cost By Vehicle
    </h3>

    <table class="w-full border">

        <thead class="bg-gray-100">

        <tr>
            <th class="border p-2">Vehicle</th>
            <th class="border p-2">Services</th>
            <th class="border p-2">Total Cost</th>
        </tr>

        </thead>

        <tbody>

        @foreach($maintenanceByVehicle as $vehicle)

            <tr>

                <td class="border p-2">
                    {{ $vehicle->registration_no }}
                </td>

                <td class="border p-2">
                    {{ $vehicle->maintenance_logs_count }}
                </td>

                <td class="border p-2">
                    Rs.
                    {{ number_format(
                        $vehicle->maintenance_logs_sum_cost ?? 0,
                        2
                    ) }}
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<div class="bg-white shadow rounded p-6">

    <h3 class="font-bold mb-4">
        Upcoming Services
    </h3>

    <table class="w-full border">

        <thead class="bg-gray-100">

        <tr>
            <th class="border p-2">Vehicle</th>
            <th class="border p-2">Service Type</th>
            <th class="border p-2">Next Service Date</th>
        </tr>

        </thead>

        <tbody>

        @forelse($upcomingServices as $service)

            <tr>

                <td class="border p-2">
                    {{ $service->vehicle->registration_no }}
                </td>

                <td class="border p-2">
                    {{ $service->maintenance_type }}
                </td>

                <td class="border p-2">
                    {{ $service->next_service_date }}
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="3"
                    class="text-center p-4">

                    No upcoming services

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</div>
</div>

</x-app-layout>