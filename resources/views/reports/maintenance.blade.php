<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Maintenance Report
    </h2>

    <div class="mb-4">

    <a href="{{ route('reports.maintenance.pdf') }}"
       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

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
                    Total Maintenance Cost
                </h3>

                <p class="text-3xl font-bold mt-3">
                    Rs. {{ number_format($totalMaintenanceCost, 2) }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-green-600">
                    Maintenance Records
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $maintenanceLogs->count() }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-bold text-orange-600">
                    Vehicles Maintained
                </h3>

                <p class="text-3xl font-bold mt-3">
                    {{ $maintenanceLogs->pluck('vehicle_id')->unique()->count() }}
                </p>
            </div>

        </div>

        <!-- Maintenance Report Table -->

        <div class="bg-white rounded-lg shadow p-6">

            <h3 class="text-xl font-bold mb-4">
                Maintenance Records Report
            </h3>

            <div class="overflow-x-auto">

                <table class="min-w-full border">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-2">Date</th>
                            <th class="border p-2">Vehicle</th>
                            <th class="border p-2">Maintenance Type</th>
                            <th class="border p-2">Cost</th>
                            <th class="border p-2">Next Service Date</th>
                            <th class="border p-2">Description</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($maintenanceLogs as $maintenance)

                            <tr>

                                <td class="border p-2">
                                    {{ $maintenance->maintenance_date }}
                                </td>

                                <td class="border p-2">
                                    {{ $maintenance->vehicle->registration_no ?? 'N/A' }}
                                </td>

                                <td class="border p-2">
                                    {{ $maintenance->maintenance_type }}
                                </td>

                                <td class="border p-2 text-right">
                                    Rs. {{ number_format($maintenance->cost, 2) }}
                                </td>

                                <td class="border p-2">
                                    {{ $maintenance->next_service_date ?? 'Not Scheduled' }}
                                </td>

                                <td class="border p-2">
                                    {{ $maintenance->description }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center p-4">

                                    No maintenance records available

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
