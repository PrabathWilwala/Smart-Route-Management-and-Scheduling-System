<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Driver Management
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
                            Drivers List
                        </h3>

                        <a href="{{ route('drivers.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Add Driver
                        </a>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full border border-gray-200">

                            <thead class="bg-gray-100">

                                <tr>
                                    <th class="border p-2">Employee No</th>
                                    <th class="border p-2">Full Name</th>
                                    <th class="border p-2">NIC</th>
                                    <th class="border p-2">License No</th>
                                    <th class="border p-2">License Expiry</th>
                                    <th class="border p-2">Phone</th>
                                    <th class="border p-2">Status</th>
                                    <th class="border p-2">Assigned Trips</th>
                                    <th class="border p-2">Working Hours</th>
                                    <th class="border p-2">Actions</th>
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
                                            {{ $driver->nic }}
                                        </td>

                                        <td class="border p-2">
                                            {{ $driver->license_no }}
                                        </td>

                                        <td class="border p-2">
                                            {{ $driver->license_expiry }}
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

                                        <td class="border p-2">

                                            <div class="flex gap-2">

                                                <a href="{{ route('drivers.edit', $driver->id) }}"
                                                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                    Edit
                                                </a>

                                                <form action="{{ route('drivers.destroy', $driver->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this driver?');">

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
    </div>

</x-app-layout>