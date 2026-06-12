<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Route
        </h2>
    </x-slot>

<div class="py-6">
    <div class="max-w-4xl mx-auto">

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('routes.update', $route->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="route_code"
                           value="{{ $route->route_code }}"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="route_name"
                           value="{{ $route->route_name }}"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="start_location"
                           value="{{ $route->start_location }}"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="end_location"
                           value="{{ $route->end_location }}"
                           class="border rounded p-2"
                           required>

                    <input type="number"
                           step="0.01"
                           name="distance"
                           value="{{ $route->distance }}"
                           class="border rounded p-2"
                           required>

                    <input type="text"
                           name="google_map_link"
                           value="{{ $route->google_map_link }}"
                           class="border rounded p-2">

                    <select name="status"
                            class="border rounded p-2">

                        <option value="Active"
                            {{ $route->status == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive"
                            {{ $route->status == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <div class="mt-6">

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Route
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
