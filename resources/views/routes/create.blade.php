<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Route
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('routes.store') }}" method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="route_code"
                           placeholder="Route Code"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="route_name"
                           placeholder="Route Name"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="start_location"
                           placeholder="Start Location"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="end_location"
                           placeholder="End Location"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="distance"
                           placeholder="Distance (KM)"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="google_map_link"
                           placeholder="Google Maps Link"
                           class="border rounded p-2">

                    <select name="status"
                            class="border rounded p-2">

                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>

                    </select>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-gray-600 text-white px-4 py-2 rounded">
                        Save Route
                    </button>

                    <a href="{{ route('routes.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded ml-2">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</div>


</x-app-layout>
