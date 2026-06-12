<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Vehicle
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('vehicles.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-2 gap-4">

                    <input type="text" name="registration_no" placeholder="Registration No" class="border rounded p-2" required>

                    <input type="text" name="vehicle_type" placeholder="Vehicle Type" class="border rounded p-2" required>

                    <input type="text" name="brand" placeholder="Brand" class="border rounded p-2" required>

                    <input type="text" name="model" placeholder="Model" class="border rounded p-2" required>

                    <input type="number" name="capacity" placeholder="Capacity" class="border rounded p-2">

                    <input type="text" name="fuel_type" placeholder="Fuel Type" class="border rounded p-2" required>

                    <select name="status" class="border rounded p-2">
                        <option value="Available">Available</option>
                        <option value="In Service">In Service</option>
                        <option value="Under Maintenance">Under Maintenance</option>
                    </select>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save Vehicle
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
