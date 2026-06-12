<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Fuel Log
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('fuel-logs.update', $fuelLog->id) }}"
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
                                {{ $fuelLog->vehicle_id == $vehicle->id ? 'selected' : '' }}>

                                {{ $vehicle->registration_no }}

                            </option>

                        @endforeach

                    </select>

                    <input type="date"
                           name="fuel_date"
                           value="{{ $fuelLog->fuel_date }}"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="liters"
                           value="{{ $fuelLog->liters }}"
                           placeholder="Fuel Liters"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="cost"
                           value="{{ $fuelLog->cost }}"
                           placeholder="Total Cost"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           name="odometer"
                           value="{{ $fuelLog->odometer }}"
                           placeholder="Odometer Reading"
                           class="border rounded p-2"
                           required>

                    <textarea name="remarks"
                              rows="3"
                              placeholder="Remarks"
                              class="border rounded p-2 md:col-span-2">{{ $fuelLog->remarks }}</textarea>

                </div>

                <div class="mt-6 flex gap-3">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Fuel Log
                    </button>

                    <a href="{{ route('fuel-logs.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
