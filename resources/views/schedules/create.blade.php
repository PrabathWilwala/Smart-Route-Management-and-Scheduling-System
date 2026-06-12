<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Schedule
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('schedules.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="driver_id" class="border rounded p-2" required>
                        <option value="">Select Driver</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">
                                {{ $driver->full_name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="vehicle_id" class="border rounded p-2" required>
                        <option value="">Select Vehicle</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">
                                {{ $vehicle->registration_no }}
                            </option>
                        @endforeach
                    </select>

                    <select name="route_id" class="border rounded p-2" required>
                        <option value="">Select Route</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">
                                {{ $route->route_name }}
                            </option>
                        @endforeach
                    </select>

                    <input type="date"
                           name="schedule_date"
                           class="border rounded p-2"
                           required>

                    <input type="time"
                           name="departure_time"
                           class="border rounded p-2"
                           required>

                    <input type="time"
                           name="arrival_time"
                           class="border rounded p-2"
                           required>

                    <select name="status" class="border rounded p-2">
                        <option value="Scheduled">Scheduled</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>

                    <select name="trip_status" class="border rounded p-2">

                        <option value="On Time">On Time</option>
                        <option value="Delayed">Delayed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>

                    </select>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-dark px-4 py-2 rounded">
                        Save Schedule
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
