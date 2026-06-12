<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Vehicle
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('vehicles.update', $vehicle->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">

                    <input type="text" name="registration_no" value="{{ $vehicle->registration_no }}" class="border rounded p-2">

                    <input type="text" name="vehicle_type" value="{{ $vehicle->vehicle_type }}" class="border rounded p-2">

                    <input type="text" name="brand" value="{{ $vehicle->brand }}" class="border rounded p-2">

                    <input type="text" name="model" value="{{ $vehicle->model }}" class="border rounded p-2">

                    <input type="number" name="capacity" value="{{ $vehicle->capacity }}" class="border rounded p-2">

                    <input type="text" name="fuel_type" value="{{ $vehicle->fuel_type }}" class="border rounded p-2">

                    <select name="status" class="border rounded p-2">

                        <option value="Available" {{ $vehicle->status == 'Available' ? 'selected' : '' }}>Available</option>

                        <option value="In Service" {{ $vehicle->status == 'In Service' ? 'selected' : '' }}>In Service</option>

                        <option value="Under Maintenance" {{ $vehicle->status == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>

                    </select>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Vehicle
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

</x-app-layout>
