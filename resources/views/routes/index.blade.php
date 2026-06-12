<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Route Management
        </h2>
    </x-slot>


<div class="py-6">
    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded p-6">

            <div class="flex justify-between mb-4">
                <h3 class="font-bold text-lg">Routes List</h3>

                <a href="{{ route('routes.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Add Route
                </a>
            </div>

            <table class="w-full border">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">Code</th>
                        <th class="border p-2">Route Name</th>
                        <th class="border p-2">Start</th>
                        <th class="border p-2">End</th>
                        <th class="border p-2">Distance</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($routes as $route)

                        <tr>

                            <td class="border p-2">{{ $route->route_code }}</td>
                            <td class="border p-2">{{ $route->route_name }}</td>
                            <td class="border p-2">{{ $route->start_location }}</td>
                            <td class="border p-2">{{ $route->end_location }}</td>
                            <td class="border p-2">{{ $route->distance }} KM</td>
                            <td class="border p-2">{{ $route->status }}</td>

                            <td class="border p-2">

                                <div class="flex gap-2">

                                    <a href="{{ route('routes.edit', $route->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('routes.destroy', $route->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete Route?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 text-white px-3 py-1 rounded">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center p-4">
                                No routes found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>


</x-app-layout>
