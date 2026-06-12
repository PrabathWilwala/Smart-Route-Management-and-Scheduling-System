<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Fuel Analytics
        </h2>
    </x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-blue-600">
            Total Fuel Consumption
        </h3>

        <p class="text-3xl mt-3">
            {{ number_format($totalFuelLiters,2) }} L
        </p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-green-600">
            Total Fuel Cost
        </h3>

        <p class="text-3xl mt-3">
            Rs. {{ number_format($totalFuelCost,2) }}
        </p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-bold text-red-600">
            Highest Fuel Usage Vehicle
        </h3>

        <p class="mt-3 font-bold">
            {{ $highestFuelVehicle?->registration_no }}
        </p>

        <p>
            {{ number_format(
                $highestFuelVehicle?->fuel_logs_sum_liters ?? 0,
                2
            ) }} L
        </p>
    </div>

</div>

<div class="bg-white shadow rounded p-6 mb-8">

    <h3 class="font-bold mb-4">
        Fuel Consumption By Vehicle
    </h3>

    <table class="w-full border">

        <thead class="bg-gray-100">

        <tr>
            <th class="border p-2">Vehicle</th>
            <th class="border p-2">Fuel Used (L)</th>
            <th class="border p-2">Total Cost</th>
        </tr>

        </thead>

        <tbody>

        @foreach($fuelByVehicle as $vehicle)

            <tr>

                <td class="border p-2">
                    {{ $vehicle->registration_no }}
                </td>

                <td class="border p-2">
                    {{ number_format(
                        $vehicle->fuel_logs_sum_liters ?? 0,
                        2
                    ) }}
                </td>

                <td class="border p-2">
                    Rs.
                    {{ number_format(
                        $vehicle->fuel_logs_sum_cost ?? 0,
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
        Monthly Fuel Cost Summary
    </h3>

    <table class="w-full border">

        <thead class="bg-gray-100">

        <tr>
            <th class="border p-2">Month</th>
            <th class="border p-2">Cost</th>
        </tr>

        </thead>

        <tbody>

        @foreach($monthlyFuelCost as $month)

            <tr>

                <td class="border p-2">
                    {{ $month->month }}
                </td>

                <td class="border p-2">
                    Rs. {{ number_format($month->total_cost,2) }}
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</div>
</div>

</x-app-layout>