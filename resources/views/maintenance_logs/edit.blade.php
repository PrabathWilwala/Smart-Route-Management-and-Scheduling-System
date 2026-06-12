<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Maintenance Log
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('maintenance-logs.update', $maintenanceLog->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <select name="vehicle_id"
                            class="border rounded p-2"
                            required>

                        <option value="">Select Vehicle</option>

                        @foreach($vehicles as $vehicle)

                            <option value="{{ $vehicle->id }}"
                                {{ $maintenanceLog->vehicle_id == $vehicle->id ? 'selected' : '' }}>

                                {{ $vehicle->registration_no }}

                            </option>

                        @endforeach

                    </select>

                    <input type="text"
                           name="maintenance_type"
                           value="{{ $maintenanceLog->maintenance_type }}"
                           placeholder="Maintenance Type"
                           class="border rounded p-2"
                           required>

                    <input type="date"
                           name="maintenance_date"
                           value="{{ $maintenanceLog->maintenance_date }}"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="cost"
                           value="{{ $maintenanceLog->cost }}"
                           placeholder="Cost"
                           class="border rounded p-2"
                           required>

                    <input type="date"
                           name="next_service_date"
                           value="{{ $maintenanceLog->next_service_date }}"
                           class="border rounded p-2">

                    <textarea name="description"
                              rows="4"
                              placeholder="Description"
                              class="border rounded p-2 md:col-span-2">{{ $maintenanceLog->description }}</textarea>

                </div>

                <div class="mt-6 flex gap-3">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-dark px-4 py-2 rounded">
                        Update Maintenance Log
                    </button>

                    <a href="{{ route('maintenance-logs.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-dark px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
