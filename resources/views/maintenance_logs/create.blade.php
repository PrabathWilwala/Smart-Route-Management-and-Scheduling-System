<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Maintenance Log
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('maintenance-logs.store') }}" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <select name="vehicle_id"
                                class="border rounded p-2"
                                required>

                            <option value="">Select Vehicle</option>

                            @foreach($vehicles as $vehicle)

                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->registration_no }}
                                </option>

                            @endforeach

                        </select>

                        <input type="text"
                               name="maintenance_type"
                               placeholder="Maintenance Type"
                               class="border rounded p-2"
                               required>

                        <input type="date"
                               name="maintenance_date"
                               class="border rounded p-2"
                               required>

                        <input type="number"
                               step="0.01"
                               name="cost"
                               placeholder="Cost"
                               class="border rounded p-2"
                               required>

                        <input type="date"
                               name="next_service_date"
                               class="border rounded p-2">

                        <textarea name="description"
                                  rows="3"
                                  placeholder="Description"
                                  class="border rounded p-2 md:col-span-2"></textarea>

                    </div>

                    <div class="mt-6">

                        <button type="submit"
                                class="bg-blue-600 text-dark px-4 py-2 rounded">
                            Save Maintenance Log
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>