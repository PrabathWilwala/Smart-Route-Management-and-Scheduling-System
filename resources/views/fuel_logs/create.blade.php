<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Fuel Log
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('fuel-logs.store') }}" method="POST">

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

                    <input type="date"
                           name="fuel_date"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="liters"
                           placeholder="Fuel Liters"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="cost"
                           placeholder="Total Cost"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           name="odometer"
                           placeholder="Odometer Reading"
                           class="border rounded p-2"
                           required>

                    <textarea name="remarks"
                              rows="3"
                              placeholder="Remarks"
                              class="border rounded p-2"></textarea>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-dark px-4 py-2 rounded">
                        Save Fuel Log
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
