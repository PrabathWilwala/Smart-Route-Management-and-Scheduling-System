<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Schedule
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('schedules.update', $schedule->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="driver_id"
                            class="border rounded p-2"
                            required>

                        <option value="">Select Driver</option>

                        @foreach($drivers as $driver)

                            <option value="{{ $driver->id }}"
                                {{ $schedule->driver_id == $driver->id ? 'selected' : '' }}>

                                {{ $driver->full_name }}

                            </option>

                        @endforeach

                    </select>

                    <select name="vehicle_id"
                            class="border rounded p-2"
                            required>

                        <option value="">Select Vehicle</option>

                        @foreach($vehicles as $vehicle)

                            <option value="{{ $vehicle->id }}"
                                {{ $schedule->vehicle_id == $vehicle->id ? 'selected' : '' }}>

                                {{ $vehicle->registration_no }}

                            </option>

                        @endforeach

                    </select>

                    <select name="route_id"
                            class="border rounded p-2"
                            required>

                        <option value="">Select Route</option>

                        @foreach($routes as $route)

                            <option value="{{ $route->id }}"
                                {{ $schedule->route_id == $route->id ? 'selected' : '' }}>

                                {{ $route->route_name }}

                            </option>

                        @endforeach

                    </select>

                    <input type="date"
                           name="schedule_date"
                           value="{{ $schedule->schedule_date }}"
                           class="border rounded p-2"
                           required>

                    <input type="time"
                           name="departure_time"
                           value="{{ $schedule->departure_time }}"
                           class="border rounded p-2"
                           required>

                    <input type="time"
                           name="arrival_time"
                           value="{{ $schedule->arrival_time }}"
                           class="border rounded p-2"
                           required>

                    <select name="status"
                            class="border rounded p-2">

                        <option value="Scheduled"
                            {{ $schedule->status == 'Scheduled' ? 'selected' : '' }}>
                            Scheduled
                        </option>

                        <option value="In Progress"
                            {{ $schedule->status == 'In Progress' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="Completed"
                            {{ $schedule->status == 'Completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                        <option value="Cancelled"
                            {{ $schedule->status == 'Cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>

                    </select>

                    <select name="trip_status"
                        class="border rounded p-2">

                    <option value="On Time"
                        {{ $schedule->trip_status == 'On Time' ? 'selected' : '' }}>
                        On Time
                    </option>

                    <option value="Delayed"
                        {{ $schedule->trip_status == 'Delayed' ? 'selected' : '' }}>
                        Delayed
                    </option>

                    <option value="Completed"
                        {{ $schedule->trip_status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                    <option value="Cancelled"
                        {{ $schedule->trip_status == 'Cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>

                </div>

                <div class="mt-6 flex gap-3">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Schedule
                    </button>

                    <a href="{{ route('schedules.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
