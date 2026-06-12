<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Schedule Management
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded p-6">

            <div class="flex justify-between mb-4">
                <h3 class="font-bold text-lg">
                    Schedule List
                </h3>

                <a href="{{ route('schedules.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Add Schedule
                </a>
            </div>

            <table class="w-full border">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Date</th>
                        <th class="border p-2">Driver</th>
                        <th class="border p-2">Vehicle</th>
                        <th class="border p-2">Route</th>
                        <th class="border p-2">Departure</th>
                        <th class="border p-2">Arrival</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($schedules as $schedule)

                        <tr>

                            <td class="border p-2">
                                {{ $schedule->schedule_date }}
                            </td>

                            <td class="border p-2">
                                {{ $schedule->driver->full_name }}
                            </td>

                            <td class="border p-2">
                                {{ $schedule->vehicle->registration_no }}
                            </td>

                            <td class="border p-2">
                                {{ $schedule->route->route_name }}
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

                            <td class="border p-2">

                                <div class="flex gap-2">

                                    <a href="{{ route('schedules.edit', $schedule->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('schedules.destroy', $schedule->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete Schedule?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 text-white px-3 py-1 rounded">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center p-4">
                                No schedules available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>


</x-app-layout>
