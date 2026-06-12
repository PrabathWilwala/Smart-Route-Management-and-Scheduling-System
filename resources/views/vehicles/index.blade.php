<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Vehicle Management & Utilization Analytics
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg">

            <div class="p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">
                        Vehicle List
                    </h3>

                    <a href="{{ route('vehicles.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Add Vehicle
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full border">

                        <thead class="bg-gray-100">
                            <tr>

                                <th class="border p-2">Registration No</th>
                                <th class="border p-2">Type</th>
                                <th class="border p-2">Brand</th>
                                <th class="border p-2">Model</th>
                                <th class="border p-2">Capacity</th>
                                <th class="border p-2">Fuel Type</th>
                                <th class="border p-2">Status</th>

                                <th class="border p-2">
                                    Assigned Trips
                                </th>

                                <th class="border p-2">
                                    Utilization %
                                </th>

                                <th class="border p-2">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse($vehicles as $vehicle)

                                @php

                                    $tripCount = $vehicle->schedules->count();

                                    $utilization =
                                        $totalTrips > 0
                                        ? ($tripCount / $totalTrips) * 100
                                        : 0;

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
                                        {{ $vehicle->capacity }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $vehicle->fuel_type }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $vehicle->status }}
                                    </td>

                                    <td class="border p-2 text-center">
                                        {{ $tripCount }}
                                    </td>

                                    <td class="border p-2 text-center">

                                        {{ number_format($utilization, 1) }}%

                                    </td>

                                    <td class="border p-2">

                                        <div class="flex gap-2">

                                            <a href="{{ route('vehicles.edit', $vehicle->id) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                Edit
                                            </a>

                                            <form action="{{ route('vehicles.destroy', $vehicle->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this vehicle?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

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
</div>

</x-app-layout>